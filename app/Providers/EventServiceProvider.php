<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Override;

final class EventServiceProvider extends ServiceProvider
{
    #[Override]
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
