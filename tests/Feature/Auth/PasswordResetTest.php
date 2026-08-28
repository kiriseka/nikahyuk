<?php

namespace Tests\Feature\Auth;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));
        $response->assertOk();
        $response->assertSee('Lupa Kata Sandi?');
    }

    public function test_user_can_request_password_reset_and_receives_queued_magic_link_email(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'pengantin@example.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->post(route('password.email'), [
            'email' => 'pengantin@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'pengantin@example.com',
        ]);

        Mail::assertQueued(ResetPasswordMail::class, function (ResetPasswordMail $mail) {
            return $mail->hasTo('pengantin@example.com')
                && str_contains(urldecode($mail->resetUrl), 'pengantin@example.com')
                && str_contains($mail->resetUrl, '/reset-password/');
        });
    }

    public function test_password_reset_request_fails_if_email_not_registered(): void
    {
        $response = $this->post(route('password.email'), [
            'email' => 'notfound@example.com',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_reset_password_screen_can_be_rendered_via_token_link(): void
    {
        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'pengantin@example.com',
            'token' => Hash::make($plainToken),
            'created_at' => now(),
        ]);

        $response = $this->get(route('password.reset', [
            'token' => $plainToken,
            'email' => 'pengantin@example.com',
        ]));

        $response->assertOk();
        $response->assertSee('Atur Kata Sandi Baru');
        $response->assertSee('pengantin@example.com');
    }

    public function test_reset_password_screen_redirects_if_token_record_missing(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'invalid-token',
            'email' => 'missing@example.com',
        ]));

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors(['email']);
    }

    public function test_reset_password_screen_redirects_if_token_expired(): void
    {
        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'pengantin@example.com',
            'token' => Hash::make($plainToken),
            'created_at' => now()->subHours(2), // Expired (> 60 minutes)
        ]);

        $response = $this->get(route('password.reset', [
            'token' => $plainToken,
            'email' => 'pengantin@example.com',
        ]));

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors(['email']);
    }

    public function test_user_can_reset_password_with_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'pengantin@example.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'pengantin@example.com',
            'token' => Hash::make($plainToken),
            'created_at' => now(),
        ]);

        $response = $this->post(route('password.update'), [
            'token' => $plainToken,
            'email' => 'pengantin@example.com',
            'password' => 'newsecretpass123',
            'password_confirmation' => 'newsecretpass123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('newsecretpass123', $user->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'pengantin@example.com']);
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'pengantin@example.com',
            'password' => Hash::make('oldpassword123'),
        ]);

        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'pengantin@example.com',
            'token' => Hash::make($plainToken),
            'created_at' => now(),
        ]);

        $response = $this->post(route('password.update'), [
            'token' => 'wrong-token-value',
            'email' => 'pengantin@example.com',
            'password' => 'newsecretpass123',
            'password_confirmation' => 'newsecretpass123',
        ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors(['email']);

        $user->refresh();
        $this->assertTrue(Hash::check('oldpassword123', $user->password));
    }

    public function test_password_reset_fails_with_unconfirmed_password(): void
    {
        User::factory()->create(['email' => 'pengantin@example.com']);

        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'pengantin@example.com',
            'token' => Hash::make($plainToken),
            'created_at' => now(),
        ]);

        $response = $this->post(route('password.update'), [
            'token' => $plainToken,
            'email' => 'pengantin@example.com',
            'password' => 'newsecretpass123',
            'password_confirmation' => 'mismatchpass',
        ]);

        $response->assertSessionHasErrors(['password']);
    }
}
