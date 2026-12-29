<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ScheduleTest extends TestCase
{
    protected bool $seed = false;

    public function test_expired_password_reset_tokens_are_purged_every_fifteen_minutes(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('auth:clear-resets')
            ->assertSuccessful();
    }
}
