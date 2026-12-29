<?php

declare(strict_types=1);

namespace App\Providers;

use App\Infrastructure\Clock\SystemClock;
use App\Infrastructure\Database\DatabaseTransactionManager;
use App\Infrastructure\Mail\LaravelMailer;
use App\Infrastructure\Notifications\LaravelNotifier;
use App\Infrastructure\Security\LaravelPasswordHasher;
use App\Infrastructure\Storage\LocalImageStorage;
use App\Services\AccessPolicy;
use App\Services\AuthService;
use App\Services\CategoryPointsService;
use App\Services\CategoryService;
use App\Services\CommentService;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\AuthServiceInterface;
use App\Services\Contracts\CategoryPointsServiceInterface;
use App\Services\Contracts\CategoryServiceInterface;
use App\Services\Contracts\CommentServiceInterface;
use App\Services\Contracts\Gateways\ClockInterface;
use App\Services\Contracts\Gateways\ImageStorageInterface;
use App\Services\Contracts\Gateways\MailerInterface;
use App\Services\Contracts\Gateways\NotifierInterface;
use App\Services\Contracts\Gateways\PasswordHasherInterface;
use App\Services\Contracts\Gateways\TransactionManagerInterface;
use App\Services\Contracts\ImageServiceInterface;
use App\Services\Contracts\LikeServiceInterface;
use App\Services\Contracts\NotificationServiceInterface;
use App\Services\Contracts\ParticipationServiceInterface;
use App\Services\Contracts\PostServiceInterface;
use App\Services\Contracts\RelationServiceInterface;
use App\Services\Contracts\ReportServiceInterface;
use App\Services\Contracts\SearchServiceInterface;
use App\Services\Contracts\TagServiceInterface;
use App\Services\Contracts\TrophyServiceInterface;
use App\Services\Contracts\UserActivityServiceInterface;
use App\Services\Contracts\UserPointServiceInterface;
use App\Services\Contracts\UserServiceInterface;
use App\Services\ImageService;
use App\Services\LikeService;
use App\Services\NotificationService;
use App\Services\ParticipationService;
use App\Services\PostService;
use App\Services\RelationService;
use App\Services\ReportService;
use App\Services\SearchService;
use App\Services\TagService;
use App\Services\TrophyService;
use App\Services\UserActivityService;
use App\Services\UserPointService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

/** Couche métier et infrastructure : interface → implémentation. */
final class BusinessServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $singletons = [
        AccessPolicyInterface::class => AccessPolicy::class,
        AuthServiceInterface::class => AuthService::class,
        CategoryPointsServiceInterface::class => CategoryPointsService::class,
        CategoryServiceInterface::class => CategoryService::class,
        CommentServiceInterface::class => CommentService::class,
        ImageServiceInterface::class => ImageService::class,
        LikeServiceInterface::class => LikeService::class,
        NotificationServiceInterface::class => NotificationService::class,
        ParticipationServiceInterface::class => ParticipationService::class,
        PostServiceInterface::class => PostService::class,
        RelationServiceInterface::class => RelationService::class,
        ReportServiceInterface::class => ReportService::class,
        SearchServiceInterface::class => SearchService::class,
        TagServiceInterface::class => TagService::class,
        TrophyServiceInterface::class => TrophyService::class,
        UserActivityServiceInterface::class => UserActivityService::class,
        UserPointServiceInterface::class => UserPointService::class,
        UserServiceInterface::class => UserService::class,

        ClockInterface::class => SystemClock::class,
        ImageStorageInterface::class => LocalImageStorage::class,
        MailerInterface::class => LaravelMailer::class,
        NotifierInterface::class => LaravelNotifier::class,
        PasswordHasherInterface::class => LaravelPasswordHasher::class,
        TransactionManagerInterface::class => DatabaseTransactionManager::class,
    ];
}
