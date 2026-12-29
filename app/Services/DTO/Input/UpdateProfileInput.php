<?php

declare(strict_types=1);

namespace App\Services\DTO\Input;

/**
 * Champs du profil envoyés par l'utilisateur : seuls les champs présents sont modifiés.
 * `badge_id` n'en fait jamais partie : il est calculé (écart E-09).
 */
final readonly class UpdateProfileInput
{
    /**
     * @param array{
     *     email?: string|null,
     *     username?: string|null,
     *     birthdate?: string|null,
     *     biography?: string|null,
     *     position?: string|null,
     *     is_private?: bool|null,
     * } $attributes
     */
    public function __construct(
        public int $actorId,
        public array $attributes,
    ) {}
}
