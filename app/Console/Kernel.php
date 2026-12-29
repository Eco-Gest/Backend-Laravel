<?php

declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Override;

final class Kernel extends ConsoleKernel
{
    #[Override]
    protected function schedule(Schedule $schedule): void
    {
        // Purge des jetons de réinitialisation de mot de passe expirés
        $schedule->command('auth:clear-resets')->everyFifteenMinutes();
    }
}
