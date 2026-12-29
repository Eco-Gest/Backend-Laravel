<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;

    protected const API_KEY = 'test-api-key';

    /** Données de référence (catégories, récompenses…) et jeu de données de démonstration. */
    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        // Toutes les routes /api exigent la clé applicative (middleware CheckApiKey)
        config(['app.api_key' => self::API_KEY]);
        $this->withHeaders([
            'Accept' => 'application/json',
            'X-API-KEY' => self::API_KEY,
        ]);
    }
}
