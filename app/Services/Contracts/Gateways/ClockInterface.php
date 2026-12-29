<?php

declare(strict_types=1);

namespace App\Services\Contracts\Gateways;

use Carbon\CarbonImmutable;

interface ClockInterface
{
    public function now(): CarbonImmutable;
}
