<?php

declare(strict_types=1);

namespace App\Notifications\Messages;

/**
 * Notification push envoyée aux appareils abonnés à un « interest » Pusher Beams.
 */
final readonly class PushMessage
{
    public function __construct(
        public string $interest,
        public string $title,
        public string $body,
    ) {}

    /**
     * Charge utile Pusher Beams pour le web, Android (FCM) et iOS (APNs).
     *
     * @return array<string, array<string, array<string, mixed>>>
     */
    public function payload(): array
    {
        $notification = ['title' => $this->title, 'body' => $this->body];

        return [
            'web' => ['notification' => $notification],
            'fcm' => ['notification' => $notification],
            'apns' => ['aps' => ['alert' => $notification]],
        ];
    }
}
