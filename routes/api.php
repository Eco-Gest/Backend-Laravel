<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ImageController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\NotificationsController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\UserActivityController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserPointCategoryController;
use App\Http\Controllers\Api\UserPostParticipationController;
use App\Http\Controllers\Api\UsersRelationController;
use App\Http\Controllers\Api\UserTrophyController;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;

/*
| Routes de l'API, préfixées par /api (RouteServiceProvider). L'ordre des déclarations fixe l'ordre
| des routes dans le contrat OpenAPI (docs/api).
*/

// Lecture publique des images, sans clé API ni jeton (affichage direct dans les clients)
Route::get('image/{path}', [ImageController::class, 'getImage'])->where('path', '.*')
    ->withoutMiddleware(ThrottleRequests::class . ':api')
    ->middleware('throttle:images');

Route::middleware('api_key')->group(static function (): void {
    Route::middleware('throttle:auth')->group(static function (): void {
        Route::post('/login', [AuthenticationController::class, 'login']);
        Route::post('/register', [AuthenticationController::class, 'register']);
        Route::post('request-reset-password', [AuthenticationController::class, 'requestResetPassword']);
        Route::post('reset-password', [AuthenticationController::class, 'resetPassword']);
    });

    Route::middleware('auth:sanctum')->group(static function (): void {
        Route::get('/me', [UserController::class, 'getUserData']);
        Route::patch('/me', [UserController::class, 'update']);
        Route::delete('/me', [UserController::class, 'destroy']);

        Route::post('change-password', [AuthenticationController::class, 'changePassword']);

        Route::post('users/{userId}/uploadImage', [ImageController::class, 'uploadImageUser'])->whereNumber('userId');
        Route::post('posts/{postId}/uploadImage', [ImageController::class, 'uploadImagePost'])->whereNumber('postId');

        Route::get('users/{userId}', [UserController::class, 'show'])->whereNumber('userId');

        Route::get('posts/{postId}/participants', [UserPostParticipationController::class, 'getParticipantsByPostId'])->whereNumber('postId');
        Route::post('posts/{postId}/participants', [UserPostParticipationController::class, 'store'])->whereNumber('postId');
        Route::patch('posts/{postId}/participants', [UserPostParticipationController::class, 'update'])->whereNumber('postId');
        Route::delete('posts/{postId}/participants/{userId}', [UserPostParticipationController::class, 'destroy'])->whereNumber(['postId', 'userId']);
        Route::patch('posts/{postId}/participants/completed', [UserPostParticipationController::class, 'endChallenge'])->whereNumber('postId');

        Route::post('/posts/{postId}/likes', [LikeController::class, 'likePost'])->whereNumber('postId');
        Route::delete('/posts/{postId}/likes', [LikeController::class, 'unlikePost'])->whereNumber('postId');

        Route::post('posts/{postId}/comments', [CommentController::class, 'store'])->whereNumber('postId');
        Route::patch('posts/comments/{id}', [CommentController::class, 'update'])->whereNumber('id');
        Route::delete('posts/comments/{id}', [CommentController::class, 'destroy'])->whereNumber('id');

        Route::get('/posts-by-tag/{tag}', [PostController::class, 'getPostsByTag']);

        Route::get('users/{userId}/actions', [UserActivityController::class, 'getUserActions'])->whereNumber('userId');
        Route::get('users/{userId}/challenges/completed', [UserActivityController::class, 'getPostsByUserCompleted'])->whereNumber('userId');
        Route::get('users/{userId}/challenges/in-progress', [UserActivityController::class, 'getPostsByUserInProgress'])->whereNumber('userId');
        Route::get('users/{userId}/challenges/abandoned', [UserActivityController::class, 'getPostsByUserAbandoned'])->whereNumber('userId');
        Route::get('users/{userId}/challenges/next', [UserActivityController::class, 'getPostsByUserNext'])->whereNumber('userId');
        Route::get('users/{userId}/posts', [UserActivityController::class, 'getPostsByUser'])->whereNumber('userId');

        Route::get('/search/{q}', [SearchController::class, 'getResult']);

        Route::post('users/{userId}/subscribe', [UsersRelationController::class, 'subscribe'])->whereNumber('userId');
        Route::delete('users/{userId}/unsubscribe', [UsersRelationController::class, 'unSubscribe'])->whereNumber('userId');
        Route::post('users/{userId}/accept-subscription-request', [UsersRelationController::class, 'acceptSubscriptionRequest'])->whereNumber('userId');
        Route::delete('users/{userId}/decline-subscription-request', [UsersRelationController::class, 'declineSubscriptionRequest'])->whereNumber('userId');
        Route::delete('users/{userId}/cancel-subscription-request', [UsersRelationController::class, 'cancelSubscriptionRequest'])->whereNumber('userId');
        Route::post('users/{userId}/block', [UsersRelationController::class, 'blockUser'])->whereNumber('userId');
        Route::delete('users/{userId}/unblock', [UsersRelationController::class, 'unblockUser'])->whereNumber('userId');

        Route::get('/me/notifications', [NotificationsController::class, 'index']);

        Route::post('/submit-report', [ReportController::class, 'submitReport']);

        Route::delete('remove-follower/{userId}', [UsersRelationController::class, 'removeFollower'])->whereNumber('userId');

        Route::apiResource('posts', PostController::class);
        Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
        // Points et trophées en lecture seule : ils sont calculés par le serveur (écart E-08)
        Route::apiResource('users/{userId}/categories-points', UserPointCategoryController::class)->only(['index', 'show']);
        Route::apiResource('users/{userId}/trophies', UserTrophyController::class)->only(['index', 'show']);
        // Pas de suppression : un tag est partagé entre les publications (écart E-10)
        Route::apiResource('tags', TagController::class)->only(['index', 'store', 'show']);
    });
});
