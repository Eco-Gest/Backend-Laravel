<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\TrustHosts;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

final class MiddlewareTest extends TestCase
{
    use BuildsDomain;

    public function test_redirect_if_authenticated_lets_guests_through(): void
    {
        $response = (new RedirectIfAuthenticated())->handle(Request::create('/'), fn(): Response => new Response('next'), 'web');

        $this->assertSame('next', $response->getContent());
    }

    public function test_redirect_if_authenticated_redirects_authenticated_users(): void
    {
        $this->actingAs($this->createUser(), 'web');

        $response = (new RedirectIfAuthenticated())->handle(Request::create('/'), fn(): Response => new Response('next'), 'web');

        $this->assertTrue($response->isRedirect(url(RouteServiceProvider::HOME)));
    }

    public function test_authenticate_returns_no_redirect_for_api_requests(): void
    {
        $request = Request::create('/api/me');
        $request->headers->set('Accept', 'application/json');

        $this->expectException(AuthenticationException::class);

        $this->app->make(Authenticate::class)->handle($request, fn(): Response => new Response(), 'sanctum');
    }

    public function test_trust_hosts_trusts_the_application_subdomains(): void
    {
        $this->assertCount(1, $this->app->make(TrustHosts::class)->hosts());
    }
}
