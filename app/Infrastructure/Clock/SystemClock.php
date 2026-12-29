<?php

declare(strict_types=1);

namespace App\Infrastructure\Clock;

use App\Services\Contracts\Gateways\ClockInterface;
use Carbon\CarbonImmutable;
use Override;

final class SystemClock implements ClockInterface
{
    #[Override]
    public function now(): CarbonImmutable
    {
        return CarbonImmutable::now();
    }
}
