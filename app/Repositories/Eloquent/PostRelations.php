<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

/** Relations chargées pour afficher une publication : une requête par relation, pas de N+1. */
final class PostRelations
{
    /** Fil, détail, listes d'un utilisateur, publications d'un tag. */
    public const DETAILS = ['category', 'tags', 'like', 'comment.users', 'user.badge', 'userPostParticipation.users'];

    /** Recherche : sans les tags ni l'auteur des commentaires. */
    public const SEARCH = ['category', 'like', 'comment', 'user.badge', 'userPostParticipation.users'];

    /** Participations d'un utilisateur, avec la publication et ses relations d'affichage. */
    public const PARTICIPATION_DETAILS = [
        'posts',
        'posts.category',
        'posts.tags',
        'posts.like',
        'posts.comment.users',
        'posts.user.badge',
        'posts.userPostParticipation.users',
    ];
}
