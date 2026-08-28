<?php

namespace Tests\Feature\Auth;

use App\Mail\RegistrationOtpMail;
use App\Models\OtpVerification;
use App\Models\Template;
use App\Models\User;
use App\Services\OtpVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed a default template
        Template::create([
            'name' => 'Elegant Classic',
            'slug' => 'elegant',
            'description' => 'Tema klasik bernuansa emas',
            'view_path' => 'guest.templates.elegant.show',
            'thumbnail' => '/images/templates/elegant.jpg',
            'tier' => 'free',
            'is_active' => true,
        ]);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));
        $response->assertOk();
        $response->assertSee('Buat Akun Gratis');
    }

    public function test_user_can_submit_registration_and_receive_queued_otp_email(): void
    {
        Mail::fake();

        $formData = [
            'name' => 'Amanda Putri',
            'email' => 'amanda@example.com',
            'password' => 'secret123',
        ];

        $response = $this->post(route('register.send-otp'), $formData);

        $response->assertRedirect(route('register.verify'));
        $response->assertSessionHas('registration_email', 'amanda@example.com');

        $this->assertDatabaseHas('otp_verifications', [
            'email' => 'amanda@example.com',
        ]);

        Mail::assertQueued(RegistrationOtpMail::class, function (RegistrationOtpMail $mail) {
            return $mail->hasTo('amanda@example.com') && strlen($mail->otp) === 6;
        });
    }

    public function test_registration_validation_fails_with_duplicate_email_or_short_password(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('register.send-otp'), [
            'name' => 'Test User',
            'email' => 'existing@example.com',
            'password' => '123',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_user_can_verify_valid_otp_and_account_is_created(): void
    {
        $otpService = app(OtpVerificationService::class);
        $email = 'amanda@example.com';
        $payload = [
            'name' => 'Amanda Putri',
            'email' => $email,
            'password' => Hash::make('secret123'),
        ];

        $otp = $otpService->generateOtp($email, $payload);

        $response = $this->withSession(['registration_email' => $email])
            ->post(route('register.verify-otp'), [
                'email' => $email,
                'otp' => $otp,
            ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'couple',
        ]);

        $this->assertDatabaseHas('couples', [
            'slug' => 'amanda-putri',
            'bride_name' => 'Amanda Putri',
            'plan' => 'free',
        ]);

        $response->assertRedirect(route('couple.onboarding', ['couple' => 'amanda-putri']));
        $this->assertAuthenticated();
        $this->assertDatabaseMissing('otp_verifications', ['email' => $email]);
    }

    public function test_invalid_otp_fails_and_increments_attempts(): void
    {
        $otpService = app(OtpVerificationService::class);
        $email = 'amanda@example.com';
        $payload = [
            'name' => 'Amanda',
            'email' => $email,
            'password' => Hash::make('secret123'),
        ];

        $otpService->generateOtp($email, $payload);

        $response = $this->withSession(['registration_email' => $email])
            ->post(route('register.verify-otp'), [
                'email' => $email,
                'otp' => '000000',
            ]);

        $response->assertSessionHasErrors(['otp']);
        $this->assertGuest();

        $record = OtpVerification::where('email', $email)->first();
        $this->assertNotNull($record);
        $this->assertEquals(1, $record->attempts);
    }

    public function test_expired_otp_is_rejected(): void
    {
        $otpService = app(OtpVerificationService::class);
        $email = 'amanda@example.com';
        $payload = [
            'name' => 'Amanda',
            'email' => $email,
            'password' => Hash::make('secret123'),
        ];

        $otp = $otpService->generateOtp($email, $payload);

        // Simulate expired timestamp
        OtpVerification::where('email', $email)->update([
            'expires_at' => now()->subMinutes(5),
        ]);

        $response = $this->withSession(['registration_email' => $email])
            ->post(route('register.verify-otp'), [
                'email' => $email,
                'otp' => $otp,
            ]);

        $response->assertSessionHasErrors(['otp']);
        $this->assertGuest();
    }
}
