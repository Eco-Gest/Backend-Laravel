<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

/**
 * Publication avec ses relations, telle qu'affichée dans le fil, le détail et les listes. `tags` vaut
 * null quand la liste n'est pas renvoyée (recherche).
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class PostDetailsOutput
{
    /**
     * @param list<TagOutput>|null $tags
     * @param list<LikeOutput> $likes
     * @param list<CommentOutput> $comments
     * @param list<ParticipationOutput> $participations
     */
    public function __construct(
        public PostOutput $post,
        public ?CategoryOutput $category,
        public ?array $tags,
        public array $likes,
        public array $comments,
        public ?UserOutput $author,
        public array $participations,
    ) {}
}
