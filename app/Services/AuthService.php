<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\PasswordResetRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AuthServiceInterface;
use App\Services\Contracts\Gateways\ClockInterface;
use App\Services\Contracts\Gateways\MailerInterface;
use App\Services\Contracts\Gateways\PasswordHasherInterface;
use App\Services\DTO\Input\ChangePasswordInput;
use App\Services\DTO\Input\RegisterInput;
use App\Services\DTO\Input\ResetPasswordInput;
use App\Services\DTO\Output\TokenOutput;
use App\Services\Exceptions\InvalidCredentialsException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Exceptions\PasswordChangeException;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Config\Repository;
use Override;

/**
 * Authentification : comptes, jetons, mots de passe et e-mails.
 *
 * Le constructeur reçoit une dépendance par paramètre (10 au plus, conventions §6).
 *
 * @SuppressWarnings("PHPMD.CouplingBetweenObjects")
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final class AuthService implements AuthServiceInterface
{
    private const TOKEN_NAME = 'authToken';

    private const RESET_TOKEN_LENGTH = 64;

    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly PasswordResetRepositoryInterface $resetTokens,
        private readonly PasswordHasherInterface $hasher,
        private readonly MailerInterface $mailer,
        private readonly ClockInterface $clock,
        private readonly Repository $config,
    ) {}

    #[Override]
    public function login(?string $email, ?string $password): TokenOutput
    {
        $user = $email === null ? null : $this->users->findByEmail($email);
        if ($user === null || $password === null || ! $this->hasher->check($password, $user->password)) {
            throw new InvalidCredentialsException('Login information is invalid.');
        }

        return new TokenOutput($this->users->createAccessToken($user, self::TOKEN_NAME));
    }

    #[Override]
    public function register(RegisterInput $input): TokenOutput
    {
        $user = $this->users->create([
            'email' => $input->email,
            'username' => $input->username,
            'password' => $this->hasher->hash($input->password),
        ]);

        return new TokenOutput($this->users->createAccessToken($user, self::TOKEN_NAME));
    }

    #[Override]
    public function changePassword(ChangePasswordInput $input): void
    {
        $user = $this->users->findById($input->actorId) ?? throw new NotFoundException();
        if (! $this->hasher->check($input->oldPassword, $user->password)) {
            throw new PasswordChangeException('Check your old password.');
        }
        if ($this->hasher->check($input->newPassword, $user->password)) {
            throw new PasswordChangeException('Please enter a password which is not similar then current password.');
        }

        $this->users->update($user, ['password' => $this->hasher->hash($input->newPassword)]);
    }

    #[Override]
    public function requestPasswordReset(string $email): void
    {
        if ($this->users->findByEmail($email) === null) {
            throw new NotFoundException();
        }

        $token = bin2hex(random_bytes(self::RESET_TOKEN_LENGTH / 2));
        $this->resetTokens->replace($email, $this->hashToken($token), $this->clock->now());
        $this->mailer->sendPasswordReset($email, $token);
    }

    #[Override]
    public function resetPassword(ResetPasswordInput $input): void
    {
        $user = $this->users->findByEmail($input->email) ?? throw new NotFoundException();
        if (! $this->isValidResetToken($input->email, $input->token)) {
            throw new PasswordChangeException('This password reset token is invalid.');
        }

        $this->users->update($user, ['password' => $this->hasher->hash($input->password)]);
        $this->resetTokens->delete($input->email);
    }

    /** Jeton à usage unique, comparé haché et à temps constant, valable `auth.passwords.users.expire` minutes (écart E-01). */
    private function isValidResetToken(string $email, string $token): bool
    {
        $stored = $this->resetTokens->find($email);
        if ($stored === null || ! hash_equals($stored['token'], $this->hashToken($token))) {
            return false;
        }

        $createdAt = $stored['created_at'] === null ? null : CarbonImmutable::parse($stored['created_at']);
        $lifetime = (int) $this->config->get('auth.passwords.users.expire', 60);

        return $createdAt !== null && $createdAt->addMinutes($lifetime)->isAfter($this->clock->now());
    }

    private function hashToken(string $token): string
    {
        return hash_hmac('sha256', $token, (string) $this->config->get('app.key'));
    }
}
