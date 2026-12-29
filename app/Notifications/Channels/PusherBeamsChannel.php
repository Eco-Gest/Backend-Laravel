<?php

declare(strict_types=1);

namespace App\Notifications\Channels;

use App\Notifications\Contracts\SendsPushNotification;
use GuzzleHttp\Client;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Notifications\Notification;
use Psr\Log\LoggerInterface;
use Pusher\PushNotifications\PushNotifications;

/**
 * Canal de notification : envoie une notification push via Pusher Beams.
 * Sans configuration (PUSHER_BEAMS_INSTANCE_ID / PUSHER_BEAMS_SECRET_KEY), l'envoi est ignoré.
 */
final class PusherBeamsChannel
{
    public function __construct(
        private readonly Repository $config,
        private readonly LoggerInterface $logger,
        private readonly ?Client $http = null,
    ) {}

    public function send(object $notifiable, Notification $notification): void
    {
        if (! $notification instanceof SendsPushNotification) {
            return;
        }

        $instanceId = $this->config->get('services.pusher_beams.instance_id');
        $secretKey = $this->config->get('services.pusher_beams.secret_key');

        if (! is_string($instanceId) || $instanceId === '' || ! is_string($secretKey) || $secretKey === '') {
            $this->logger->info('Pusher Beams non configuré : notification push ignorée.', [
                'notification' => $notification::class,
                'notifiable' => $notifiable::class,
            ]);

            return;
        }

        $message = $notification->toPushNotification();

        $client = new PushNotifications(['instanceId' => $instanceId, 'secretKey' => $secretKey], $this->http);
        $client->publishToInterests([$message->interest], $message->payload());
    }
}
