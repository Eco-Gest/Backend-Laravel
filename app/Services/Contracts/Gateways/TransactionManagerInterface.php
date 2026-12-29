<?php

declare(strict_types=1);

namespace App\Services\Contracts\Gateways;

interface TransactionManagerInterface
{
    /**
     * Exécute le traitement dans une transaction : tout est annulé si une exception est levée.
     *
     * @template T
     * @param callable(): T $operation
     * @return T
     */
    public function run(callable $operation): mixed;
}
