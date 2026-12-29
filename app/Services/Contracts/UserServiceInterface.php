<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Input\UpdateProfileInput;
use App\Services\DTO\Output\UserOutput;
use App\Services\DTO\Output\UserProfileOutput;
use App\Services\Exceptions\NotFoundException;

interface UserServiceInterface
{
    /** @throws NotFoundException */
    public function myProfile(int $actorId): UserProfileOutput;

    /** @throws NotFoundException */
    public function profile(int $viewerId, int $userId): UserProfileOutput;

    /** @throws NotFoundException */
    public function updateProfile(UpdateProfileInput $input): UserOutput;

    /** Supprime le compte et ses actions ; ses défis et commentaires sont conservés sans auteur. */
    public function deleteAccount(int $actorId): void;
}
