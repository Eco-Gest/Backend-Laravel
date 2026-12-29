<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Canaux privés de notifications temps réel : chaque utilisateur n'écoute que les siens
foreach (['like', 'subscription', 'comment'] as $channel) {
    Broadcast::channel($channel . '.user.{id}', static fn(User $user, string $id): bool => $user->id === (int) $id);
}
