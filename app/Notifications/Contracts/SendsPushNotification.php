<?php

declare(strict_types=1);

namespace App\Notifications\Contracts;

use App\Notifications\Messages\PushMessage;

/**
 * Notification pouvant être envoyée par le canal PusherBeamsChannel.
 */
interface SendsPushNotification
{
    public function toPushNotification(): PushMessage;
}
