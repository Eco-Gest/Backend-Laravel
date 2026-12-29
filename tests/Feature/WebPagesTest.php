<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class WebPagesTest extends TestCase
{
    public function test_the_regulation_page_is_public(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_the_terms_of_use_page_is_public(): void
    {
        $this->get('/cgu')->assertOk();
    }
}
