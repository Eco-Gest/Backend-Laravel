<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Mail\ResetPasswordMail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

final class AuthenticationApiTest extends ApiTestCase
{
    public function test_login_fails_with_wrong_password(): void
    {
        $user = $this->createUser();

        $this->postJson('api/login', ['email' => $user->email, 'password' => 'Wrong!12345'])
            ->assertStatus(400)
            ->assertJsonPath('message', 'Login information is invalid.');
    }

    public function test_register_rejects_an_invalid_email(): void
    {
        $this->postJson('api/register', ['email' => 'not-an-email', 'username' => 'valid_name', 'password' => self::PASSWORD])
            ->assertStatus(400)
            ->assertJsonPath('message', 'Email format is invalid.');
    }

    public function test_register_rejects_an_email_already_used(): void
    {
        $user = $this->createUser();

        $this->postJson('api/register', ['email' => $user->email, 'username' => 'another_name', 'password' => self::PASSWORD])
            ->assertStatus(409)
            ->assertJsonPath('message', 'Email already used.');
    }

    public function test_register_rejects_a_too_short_username(): void
    {
        $this->postJson('api/register', ['email' => 'new@example.com', 'username' => 'abc', 'password' => self::PASSWORD])
            ->assertStatus(400);
    }

    public function test_register_rejects_a_username_already_used(): void
    {
        $user = $this->createUser();

        $this->postJson('api/register', ['email' => 'new@example.com', 'username' => $user->username, 'password' => self::PASSWORD])
            ->assertStatus(409)
            ->assertJsonPath('message', 'Username already used.');
    }

    public function test_register_rejects_a_weak_password(): void
    {
        $this->postJson('api/register', ['email' => 'new@example.com', 'username' => 'new_user', 'password' => 'password'])
            ->assertStatus(400)
            ->assertJsonPath('message', 'Password format is invalid.');
    }

    public function test_change_password_updates_the_password(): void
    {
        $user = $this->actingAsUser($this->createUser());

        $this->postJson('api/change-password', [
            'old_password' => self::PASSWORD,
            'new_password' => 'Other!54321',
            'confirm_password' => 'Other!54321',
        ])
            ->assertOk()
            ->assertJsonPath('status', 200);

        $this->assertTrue(Hash::check('Other!54321', (string) $user->fresh()?->password));
    }

    public function test_change_password_rejects_a_wrong_old_password(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/change-password', [
            'old_password' => 'Wrong!12345',
            'new_password' => 'Other!54321',
            'confirm_password' => 'Other!54321',
        ])->assertJsonPath('status', 400)->assertJsonPath('message', 'Check your old password.');
    }

    public function test_change_password_rejects_the_current_password(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/change-password', [
            'old_password' => self::PASSWORD,
            'new_password' => self::PASSWORD,
            'confirm_password' => self::PASSWORD,
        ])->assertJsonPath('status', 400);
    }

    public function test_change_password_rejects_an_invalid_confirmation(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/change-password', [
            'old_password' => self::PASSWORD,
            'new_password' => 'Other!54321',
            'confirm_password' => 'Different!1',
        ])->assertJsonPath('status', 400);
    }

    public function test_change_password_requires_authentication(): void
    {
        $this->postJson('api/change-password')->assertUnauthorized();
    }

    public function test_request_reset_password_sends_an_email_with_a_token(): void
    {
        $user = $this->createUser();

        $this->postJson('api/request-reset-password', ['email' => $user->email])
            ->assertOk()
            ->assertJsonPath('message', 'Email sent to reset password');

        Mail::assertSent(ResetPasswordMail::class, fn(ResetPasswordMail $mail): bool => $mail->hasTo($user->email));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_request_reset_password_fails_for_an_unknown_email(): void
    {
        $this->postJson('api/request-reset-password', ['email' => 'unknown@example.com'])->assertNotFound();
    }

    public function test_reset_password_with_a_valid_token_updates_the_password(): void
    {
        $user = $this->createUser();
        $this->storeResetToken($user->email, 'valid-token');

        $this->postJson('api/reset-password', [
            'token' => 'valid-token',
            'email' => $user->email,
            'password' => 'Reset!12345',
            'confirm_password' => 'Reset!12345',
        ])->assertOk()->assertJsonPath('status', 200);

        $this->assertTrue(Hash::check('Reset!12345', (string) $user->fresh()?->password));
    }

    public function test_reset_password_rejects_an_invalid_password(): void
    {
        $user = $this->createUser();

        $this->postJson('api/reset-password', [
            'token' => 'valid-token',
            'email' => $user->email,
            'password' => 'weak',
            'confirm_password' => 'weak',
        ])->assertJsonPath('status', 400);
    }

    public function test_reset_password_fails_for_an_unknown_email(): void
    {
        $this->postJson('api/reset-password', ['email' => 'unknown@example.com'])->assertNotFound();
    }

    public function test_reset_password_rejects_a_forged_token(): void
    {
        $user = $this->createUser();
        $this->storeResetToken($user->email, 'valid-token');

        $this->postJson('api/reset-password', $this->resetPayload($user->email, 'forged-token'))
            ->assertOk()
            ->assertJsonPath('status', 400)
            ->assertJsonPath('message', 'This password reset token is invalid.');

        $this->assertTrue(Hash::check(self::PASSWORD, (string) $user->fresh()?->password));
    }

    public function test_reset_password_rejects_an_expired_token(): void
    {
        $user = $this->createUser();
        $this->storeResetToken($user->email, 'valid-token', now()->subMinutes(61));

        $this->postJson('api/reset-password', $this->resetPayload($user->email, 'valid-token'))->assertJsonPath('status', 400);
    }

    public function test_a_reset_token_can_be_used_only_once(): void
    {
        $user = $this->createUser();
        $this->storeResetToken($user->email, 'valid-token');

        $this->postJson('api/reset-password', $this->resetPayload($user->email, 'valid-token'))->assertJsonPath('status', 200);
        $this->postJson('api/reset-password', $this->resetPayload($user->email, 'valid-token'))->assertJsonPath('status', 400);
    }

    public function test_the_token_sent_by_email_resets_the_password(): void
    {
        $user = $this->createUser();
        $this->postJson('api/request-reset-password', ['email' => $user->email])->assertOk();
        $token = '';
        Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $mail) use (&$token): bool {
            $token = $mail->data['token'];

            return true;
        });

        $this->assertDatabaseMissing('password_reset_tokens', ['token' => $token]);
        $this->postJson('api/reset-password', $this->resetPayload($user->email, $token))->assertJsonPath('status', 200);
    }

    public function test_login_is_rate_limited(): void
    {
        foreach (range(1, 10) as $attempt) {
            $this->postJson('api/login', ['email' => 'unknown@example.com', 'password' => 'x' . $attempt])->assertStatus(400);
        }

        $this->postJson('api/login', ['email' => 'unknown@example.com', 'password' => 'x'])->assertTooManyRequests();
    }

    private function storeResetToken(string $email, string $token, ?Carbon $createdAt = null): void
    {
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => hash_hmac('sha256', $token, (string) config('app.key')),
            'created_at' => $createdAt ?? now(),
        ]);
    }

    /** @return array<string, string> */
    private function resetPayload(string $email, string $token): array
    {
        return ['token' => $token, 'email' => $email, 'password' => 'Reset!12345', 'confirm_password' => 'Reset!12345'];
    }
}
