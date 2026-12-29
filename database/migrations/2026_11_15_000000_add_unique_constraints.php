<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Contraintes d'unicité (architecture §9.3). Les doublons existants sont d'abord fusionnés ou supprimés :
 * - likes, tag_post : la ligne la plus ancienne est gardée ;
 * - user_post_participation : la plus ancienne, terminée si l'une des lignes l'était ;
 * - user_point_category : la plus ancienne, avec la somme des points de toutes les lignes ;
 * - users_relation : la plus restrictive (blocked, puis approved, pending, denied), puis la plus ancienne ;
 * - tags : le plus ancien de chaque libellé, les publications des doublons lui sont rattachées ;
 * - password_reset_tokens : le jeton le plus récent de chaque e-mail.
 */
return new class extends Migration {
    /** @var array<string, list<string>> table => colonnes uniques */
    private const UNIQUES = [
        'likes' => ['post_id', 'user_id'],
        'user_post_participation' => ['post_id', 'participant_id'],
        'user_point_category' => ['user_id', 'category_id'],
        'users_relation' => ['follower_id', 'following_id'],
        'tag_post' => ['tag_id', 'post_id'],
        'tags' => ['label'],
    ];

    public function up(): void
    {
        DB::transaction(function (): void {
            $this->mergeTags();
            $this->mergeParticipations();
            $this->mergePoints();
            $this->keepMostRestrictiveRelation();
            $this->keepOldest('likes', 'post_id, user_id');
            $this->keepOldest('tag_post', 'tag_id, post_id');
            $this->keepLatestResetToken();

            foreach (self::UNIQUES as $table => $columns) {
                Schema::table($table, static function (Blueprint $blueprint) use ($columns): void {
                    $blueprint->unique($columns);
                });
            }
            Schema::table('password_reset_tokens', static function (Blueprint $table): void {
                $table->primary('email');
            });
        });
    }

    public function down(): void
    {
        Schema::table('password_reset_tokens', static function (Blueprint $table): void {
            $table->dropPrimary();
        });
        foreach (self::UNIQUES as $table => $columns) {
            Schema::table($table, static function (Blueprint $blueprint) use ($columns): void {
                $blueprint->dropUnique($columns);
            });
        }
    }

    private function keepOldest(string $table, string $columns): void
    {
        DB::statement(
            "DELETE FROM {$table} WHERE id IN (
                SELECT id FROM (
                    SELECT id, ROW_NUMBER() OVER (PARTITION BY {$columns} ORDER BY id) AS rank FROM {$table}
                ) ranked WHERE rank > 1
            )",
        );
    }

    private function mergeTags(): void
    {
        DB::statement(
            'UPDATE tag_post SET tag_id = kept.id
            FROM tags duplicate
            JOIN (SELECT label, MIN(id) AS id FROM tags WHERE label IS NOT NULL GROUP BY label) kept
                ON kept.label = duplicate.label
            WHERE tag_post.tag_id = duplicate.id AND duplicate.id <> kept.id',
        );
        $this->keepOldest('tag_post', 'tag_id, post_id');
        DB::statement(
            'DELETE FROM tags WHERE label IS NOT NULL AND id NOT IN (SELECT MIN(id) FROM tags WHERE label IS NOT NULL GROUP BY label)',
        );
    }

    private function mergeParticipations(): void
    {
        DB::statement(
            'UPDATE user_post_participation SET is_completed = true
            WHERE is_completed = false AND EXISTS (
                SELECT 1 FROM user_post_participation other
                WHERE other.post_id = user_post_participation.post_id
                    AND other.participant_id = user_post_participation.participant_id
                    AND other.is_completed = true
            )',
        );
        $this->keepOldest('user_post_participation', 'post_id, participant_id');
    }

    private function mergePoints(): void
    {
        DB::statement(
            'UPDATE user_point_category SET current_point = totals.current_point, total_point = totals.total_point
            FROM (
                SELECT user_id, category_id, MIN(id) AS id, SUM(current_point) AS current_point, SUM(total_point) AS total_point
                FROM user_point_category GROUP BY user_id, category_id HAVING COUNT(*) > 1
            ) totals
            WHERE user_point_category.id = totals.id',
        );
        $this->keepOldest('user_point_category', 'user_id, category_id');
    }

    private function keepMostRestrictiveRelation(): void
    {
        DB::statement(
            "DELETE FROM users_relation WHERE id IN (
                SELECT id FROM (
                    SELECT id, ROW_NUMBER() OVER (
                        PARTITION BY follower_id, following_id
                        ORDER BY CASE status WHEN 'blocked' THEN 0 WHEN 'approved' THEN 1 WHEN 'pending' THEN 2 ELSE 3 END, id
                    ) AS rank FROM users_relation
                ) ranked WHERE rank > 1
            )",
        );
    }

    private function keepLatestResetToken(): void
    {
        DB::statement(
            'DELETE FROM password_reset_tokens WHERE ctid IN (
                SELECT ctid FROM (
                    SELECT ctid, ROW_NUMBER() OVER (PARTITION BY email ORDER BY created_at DESC NULLS LAST) AS rank
                    FROM password_reset_tokens
                ) ranked WHERE rank > 1
            )',
        );
    }
};
