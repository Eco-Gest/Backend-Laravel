<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\NotificationOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Notification prête à afficher : seuls les champs renseignés sont renvoyés. @property-read NotificationOutput $resource */
final class NotificationResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $item = $this->resource;
        $record = $item->notification;

        return [
            'user' => $this->when($item->user !== null, fn(): UserResource => new UserResource($item->user)),
            'post' => $this->when($item->post !== null, fn(): PostResource => new PostResource($item->post)),
            'comment' => $this->when($item->comment !== null, fn(): CommentResource => new CommentResource($item->comment)),
            'subscription' => $this->when($item->subscription !== null, fn(): RelationResource => new RelationResource($item->subscription)),
            'title' => $this->when($item->title !== null, $item->title),
            'notification' => $this->when($record !== null, fn(): array => [
                'id' => $record?->id,
                'type' => $record?->type,
                'notifiable_type' => $record?->notifiableType,
                'notifiable_id' => $record?->notifiableId,
                'data' => $record?->data,
                'read_at' => $record?->readAt?->toJSON(),
                'created_at' => $record?->createdAt?->toJSON(),
                'updated_at' => $record?->updatedAt?->toJSON(),
            ]),
        ];
    }
}
