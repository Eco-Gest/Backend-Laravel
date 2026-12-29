<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use App\Services\Contracts\Gateways\TransactionManagerInterface;
use Illuminate\Database\ConnectionInterface;
use Override;

final class DatabaseTransactionManager implements TransactionManagerInterface
{
    public function __construct(
        private readonly ConnectionInterface $connection,
    ) {}

    #[Override]
    public function run(callable $operation): mixed
    {
        return $this->connection->transaction(static fn(): mixed => $operation());
    }
}
