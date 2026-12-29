<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

/**
 * Base des tests HTTP de l'API : aucune notification (Pusher) ni aucun mail n'est réellement envoyé.
 */
abstract class ApiTestCase extends TestCase
{
    use BuildsDomain;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        Mail::fake();
    }
}
