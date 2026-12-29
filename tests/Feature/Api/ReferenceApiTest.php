<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Mail\ReportMail;
use App\Models\Like;
use App\Models\Tag;
use App\Notifications\PostCommented;
use App\Notifications\PostLiked;
use App\Notifications\UserSubscribed;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

final class ReferenceApiTest extends ApiTestCase
{
    public function test_categories_are_listed_and_shown(): void
    {
        $this->actingAsUser($this->createUser());

        $this->getJson('api/categories')->assertOk()->assertJsonCount(9);
        $this->getJson('api/categories/1')->assertOk()->assertJsonPath('title', 'Mobilité');
    }

    public function test_tags_are_listed_shown_and_created_but_not_deleted(): void
    {
        $this->actingAsUser($this->createUser());
        $tag = Tag::query()->create(['label' => 'a-supprimer']);

        $this->getJson('api/tags')->assertOk()->assertJsonFragment(['label' => 'velotaf']);
        $this->getJson('api/tags/velotaf')->assertOk();
        $this->postJson('api/tags', ['tag' => 'compost'])->assertOk()->assertJsonPath('label', 'compost');
        $this->postJson('api/tags', [])->assertUnprocessable();
        $this->getJson('api/tags/inconnu')->assertNotFound();
        // Écart E-10 : les tags sont partagés entre les publications, aucune route de suppression
        $this->deleteJson("api/tags/{$tag->id}")->assertMethodNotAllowed();

        $this->assertDatabaseHas('tags', ['id' => $tag->id]);
    }

    public function test_notifications_list_likes_comments_and_subscriptions(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $fan = $this->createUser();
        $post = $this->createAction($me);
        $like = $this->like($fan, $post);
        $comment = $this->comment($fan, $post);
        $pending = $this->relate($fan, $me, 'pending');
        $followed = $this->createPrivateUser();
        $accepted = $this->relate($me, $followed, 'approved');
        $follower = $this->createUser();
        $direct = $this->relate($follower, $me, 'approved');

        foreach ([
            [PostLiked::class, ['like_id' => $like->id]],
            [PostCommented::class, ['comment_id' => $comment->id]],
            [UserSubscribed::class, ['subscription_id' => $pending->id]],
            [UserSubscribed::class, ['subscription_id' => $accepted->id]],
            [UserSubscribed::class, ['subscription_id' => $direct->id]],
        ] as [$type, $data]) {
            $me->notifications()->create(['id' => (string) Str::uuid(), 'type' => $type, 'data' => $data]);
        }

        $titles = array_column($this->getJson('api/me/notifications')->assertOk()->json(), 'title');

        $this->assertContains("{$fan->username} a liké votre publication !", $titles);
        $this->assertContains("{$fan->username} a commenté votre publication !", $titles);
        $this->assertContains("{$fan->username} a demandé à vous suivre !", $titles);
        $this->assertContains("{$followed->username} a accepté votre demande d'invitation !", $titles);
        $this->assertContains("{$follower->username} vous suit maintenant !", $titles);
        $this->assertCount(5, $titles);
    }

    public function test_notifications_of_deleted_objects_are_empty(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $like = $this->like($this->createUser(), $this->createAction($me));
        $me->notifications()->create(['id' => (string) Str::uuid(), 'type' => PostLiked::class, 'data' => ['like_id' => $like->id]]);
        Like::query()->whereKey($like->id)->delete();

        $this->getJson('api/me/notifications')->assertOk()->assertExactJson([[]]);
    }

    public function test_a_report_is_sent_to_the_moderation(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/submit-report', [
            'ID' => 1,
            'title' => 'Semaine de vélo taf',
            'authorID' => 1,
            'result' => 'Contenu inapproprié',
            'content' => 'Détail',
        ])->assertOk();

        Mail::assertSent(ReportMail::class, fn(ReportMail $mail): bool => $mail->hasTo('report@ecogest.dev'));
    }

    public function test_a_report_requires_its_fields(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/submit-report', [])->assertUnprocessable();
    }

    public function test_creating_an_existing_tag_returns_it(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/tags', ['tag' => 'velotaf'])->assertOk()->assertJsonPath('id', 1);

        $this->assertSame(1, Tag::query()->where('label', 'velotaf')->count());
    }
}
