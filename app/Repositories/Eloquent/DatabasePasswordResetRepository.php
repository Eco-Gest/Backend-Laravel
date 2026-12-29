<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\PasswordResetRepositoryInterface;
use Carbon\CarbonImmutable;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Query\Builder;
use Override;

final class DatabasePasswordResetRepository implements PasswordResetRepositoryInterface
{
    private const TABLE = 'password_reset_tokens';

    public function __construct(
        private readonly ConnectionInterface $connection,
    ) {}

    #[Override]
    public function replace(string $email, string $tokenHash, CarbonImmutable $createdAt): void
    {
        $this->delete($email);
        $this->table()->insert(['email' => $email, 'token' => $tokenHash, 'created_at' => $createdAt]);
    }

    #[Override]
    public function find(string $email): ?array
    {
        /** @var object{token: string, created_at: string|null}|null $row */
        $row = $this->table()->where('email', $email)->orderByDesc('created_at')->first(['token', 'created_at']);

        return $row === null ? null : ['token' => $row->token, 'created_at' => $row->created_at];
    }

    #[Override]
    public function delete(string $email): void
    {
        $this->table()->where('email', $email)->delete();
    }

    private function table(): Builder
    {
        return $this->connection->table(self::TABLE);
    }
}
