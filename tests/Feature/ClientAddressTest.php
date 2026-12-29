<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

final class ClientAddressTest extends TestCase
{
    private const PROXY = '172.18.0.1';

    protected function setUp(): void
    {
        parent::setUp();

        Route::get('client', static fn(Request $request): array => ['ip' => $request->ip(), 'root' => $request->root()]);
    }

    public function test_the_client_address_is_read_through_both_proxies(): void
    {
        $this->visit(self::PROXY, '203.0.113.7, 172.19.0.1', '/client')->assertJsonPath('ip', '203.0.113.7');
    }

    public function test_an_address_added_by_the_client_is_ignored(): void
    {
        $this->visit(self::PROXY, '198.51.100.1, 203.0.113.7, 172.19.0.1', '/client')->assertJsonPath('ip', '203.0.113.7');
        $this->visit('203.0.113.7', '198.51.100.1', '/client')->assertJsonPath('ip', '203.0.113.7');
    }

    public function test_the_host_sent_by_the_client_is_ignored(): void
    {
        $this->call('GET', '/client', server: [
            'REMOTE_ADDR' => self::PROXY,
            'HTTP_X_FORWARDED_HOST' => 'pirate.example',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->assertJsonPath('root', 'https://localhost');
    }

    public function test_images_have_their_own_limit_for_each_visitor(): void
    {
        $image = '/api/image/public/posts/absente.jpg';

        for ($count = 1; $count <= 600; ++$count) {
            $this->visit(self::PROXY, '203.0.113.7', $image)->assertNotFound();
        }

        $this->visit(self::PROXY, '203.0.113.7', $image)->assertStatus(Response::HTTP_TOO_MANY_REQUESTS);
        $this->visit(self::PROXY, '203.0.113.8', $image)->assertNotFound();
        // Les images ne consomment pas la limite des autres routes
        $this->visit(self::PROXY, '203.0.113.7', '/api/categories')->assertUnauthorized();
    }

    private function visit(string $address, string $forwardedFor, string $uri): TestResponse
    {
        return $this->call('GET', $uri, server: [
            'REMOTE_ADDR' => $address,
            'HTTP_X_FORWARDED_FOR' => $forwardedFor,
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_API_KEY' => (string) config('app.api_key'),
        ]);
    }
}
