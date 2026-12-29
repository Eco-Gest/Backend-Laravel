<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * Enregistrement brut d'une notification (table `notifications`).
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class NotificationRecordOutput
{
    /** @param array<string, mixed> $data */
    public function __construct(
        public string $id,
        public string $type,
        public string $notifiableType,
        public int $notifiableId,
        public array $data,
        public ?CarbonImmutable $readAt,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
    ) {}
}
