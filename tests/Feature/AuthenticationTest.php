<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

final class AuthenticationTest extends TestCase
{
    private const PASSWORD = 'Demo!12345';

    public function test_login_requires_email_and_password(): void
    {
        $this->postJson('api/login')
            ->assertStatus(400);
    }

    public function test_register_requires_email_username_and_password(): void
    {
        $this->postJson('api/register')
            ->assertStatus(400);
    }

    public function test_login_succeeds_with_valid_credentials(): void
    {
        $user = $this->createUser();

        $token = $this->postJson('api/login', ['email' => $user->email, 'password' => self::PASSWORD])
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type'])
            ->json('access_token');

        // L'API est sans état : seul le jeton authentifie les requêtes suivantes
        $this->assertGuest('web');
        $this->withToken((string) $token)->getJson('api/me')->assertOk()->assertJsonPath('id', $user->id);
    }

    public function test_register_creates_the_account_and_returns_a_token(): void
    {
        $this->postJson('api/register', [
            'email' => 'doe@example.com',
            'username' => 'doe-example',
            'password' => self::PASSWORD,
        ])
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type']);

        $this->assertDatabaseHas('users', ['email' => 'doe@example.com', 'username' => 'doe-example']);
    }

    public function test_me_returns_the_authenticated_user(): void
    {
        $user = $this->createUser();
        $token = $user->createToken('authToken')->plainTextToken;

        $this->withToken($token)
            ->getJson('api/me')
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }

    public function test_api_rejects_requests_without_api_key(): void
    {
        $this->withHeaders(['X-API-KEY' => ''])
            ->postJson('api/login')
            ->assertForbidden();
    }

    private function createUser(): User
    {
        return User::factory()->create([
            'email' => 'doe@example.com',
            'username' => 'doe-example',
            'password' => self::PASSWORD,
        ]);
    }
}
