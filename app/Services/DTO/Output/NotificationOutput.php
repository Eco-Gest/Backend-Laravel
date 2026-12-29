<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

/**
 * Notification prête à afficher. Chaque champ vaut null quand il ne s'applique pas (objet supprimé,
 * autre type de notification).
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class NotificationOutput
{
    public function __construct(
        public ?UserOutput $user = null,
        public ?PostOutput $post = null,
        public ?CommentOutput $comment = null,
        public ?RelationOutput $subscription = null,
        public ?string $title = null,
        public ?NotificationRecordOutput $notification = null,
    ) {}
}
