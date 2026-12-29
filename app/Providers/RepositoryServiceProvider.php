<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\LikeRepositoryInterface;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use App\Repositories\Contracts\ParticipationRepositoryInterface;
use App\Repositories\Contracts\PasswordResetRepositoryInterface;
use App\Repositories\Contracts\PointRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\RelationRepositoryInterface;
use App\Repositories\Contracts\RewardRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\TrophyRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\DatabasePasswordResetRepository;
use App\Repositories\Eloquent\EloquentCategoryRepository;
use App\Repositories\Eloquent\EloquentCommentRepository;
use App\Repositories\Eloquent\EloquentLikeRepository;
use App\Repositories\Eloquent\EloquentNotificationRepository;
use App\Repositories\Eloquent\EloquentParticipationRepository;
use App\Repositories\Eloquent\EloquentPointRepository;
use App\Repositories\Eloquent\EloquentPostRepository;
use App\Repositories\Eloquent\EloquentRelationRepository;
use App\Repositories\Eloquent\EloquentRewardRepository;
use App\Repositories\Eloquent\EloquentTagRepository;
use App\Repositories\Eloquent\EloquentTrophyRepository;
use App\Repositories\Eloquent\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

/** Couche d'accès aux données : interface de repository → implémentation Eloquent. */
final class RepositoryServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $singletons = [
        CategoryRepositoryInterface::class => EloquentCategoryRepository::class,
        CommentRepositoryInterface::class => EloquentCommentRepository::class,
        LikeRepositoryInterface::class => EloquentLikeRepository::class,
        NotificationRepositoryInterface::class => EloquentNotificationRepository::class,
        ParticipationRepositoryInterface::class => EloquentParticipationRepository::class,
        PasswordResetRepositoryInterface::class => DatabasePasswordResetRepository::class,
        PointRepositoryInterface::class => EloquentPointRepository::class,
        PostRepositoryInterface::class => EloquentPostRepository::class,
        RelationRepositoryInterface::class => EloquentRelationRepository::class,
        RewardRepositoryInterface::class => EloquentRewardRepository::class,
        TagRepositoryInterface::class => EloquentTagRepository::class,
        TrophyRepositoryInterface::class => EloquentTrophyRepository::class,
        UserRepositoryInterface::class => EloquentUserRepository::class,
    ];
}
