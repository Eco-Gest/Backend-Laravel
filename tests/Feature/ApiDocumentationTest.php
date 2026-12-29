<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ApiDocumentationTest extends TestCase
{
    public function test_the_documentation_requires_the_api_key_outside_local(): void
    {
        config(['app.api_key' => 'cle-de-test']);

        $this->get('api-doc')->assertForbidden();
        $this->get('api-doc', ['X-API-KEY' => 'cle-de-test'])->assertOk();
    }
}
