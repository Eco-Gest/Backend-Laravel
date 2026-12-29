<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Input\ChangePasswordInput;
use App\Services\DTO\Input\RegisterInput;
use App\Services\DTO\Input\ResetPasswordInput;
use App\Services\DTO\Output\TokenOutput;
use App\Services\Exceptions\InvalidCredentialsException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Exceptions\PasswordChangeException;

interface AuthServiceInterface
{
    /** @throws InvalidCredentialsException */
    public function login(?string $email, ?string $password): TokenOutput;

    public function register(RegisterInput $input): TokenOutput;

    /** @throws PasswordChangeException */
    public function changePassword(ChangePasswordInput $input): void;

    /** @throws NotFoundException */
    public function requestPasswordReset(string $email): void;

    /** @throws NotFoundException|PasswordChangeException */
    public function resetPassword(ResetPasswordInput $input): void;
}
