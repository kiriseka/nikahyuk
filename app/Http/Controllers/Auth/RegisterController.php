<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegistrationOtpMail;
use App\Models\Couple;
use App\Models\CoupleTheme;
use App\Models\OtpVerification;
use App\Models\Template;
use App\Models\User;
use App\Services\OtpVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function __construct(
        public OtpVerificationService $otpService
    ) {}

    /**
     * Show the couple registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle initial registration submission and send OTP.
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'bride_name' => ['required', 'string', 'max:255'],
            'groom_name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:couples,slug', 'regex:/^[a-z0-9-]+$/'],
            'wedding_date' => ['nullable', 'date'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'slug.unique' => 'Tautan / slug ini sudah digunakan pasangan lain. Silakan pilih slug lain.',
            'slug.regex' => 'Format slug hanya boleh berisi huruf kecil, angka, dan tanda minus (-).',
            'password.min' => 'Password minimal harus 6 karakter.',
        ]);

        $normalizedEmail = strtolower(trim($validated['email']));

        $payload = [
            'name' => $validated['name'],
            'email' => $normalizedEmail,
            'password' => Hash::make($validated['password']),
            'bride_name' => $validated['bride_name'],
            'groom_name' => $validated['groom_name'],
            'slug' => Str::slug($validated['slug']),
            'wedding_date' => $validated['wedding_date'] ?? null,
        ];

        $otp = $this->otpService->generateOtp($normalizedEmail, $payload);

        Mail::to($normalizedEmail)->send(new RegistrationOtpMail($otp, $validated['name']));

        $request->session()->put('registration_email', $normalizedEmail);

        return redirect()->route('register.verify')->with('status', 'Kode verifikasi telah dikirimkan ke email Anda.');
    }

    /**
     * Show the OTP verification form.
     */
    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('registration_email');

        if (! $email) {
            return redirect()->route('register')->withErrors([
                'email' => 'Silakan lengkapi formulir pendaftaran terlebih dahulu.',
            ]);
        }

        $cooldown = $this->otpService->getRemainingCooldown($email);

        return view('auth.verify-otp', [
            'email' => $email,
            'cooldown' => $cooldown,
        ]);
    }

    /**
     * Verify the submitted OTP and create User + Couple.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.size' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $email = $request->session()->get('registration_email') ?? $request->input('email');

        if (! $email) {
            return redirect()->route('register')->withErrors([
                'email' => 'Sesi pendaftaran tidak valid. Silakan daftar ulang.',
            ]);
        }

        $normalizedEmail = strtolower(trim($email));
        $result = $this->otpService->verifyOtp($normalizedEmail, $request->input('otp'));

        if ($result['status'] !== 'success') {
            return back()->withErrors([
                'otp' => $result['message'],
            ]);
        }

        $payload = $result['payload'];

        // Double check email uniqueness before creating account
        if (User::where('email', $payload['email'])->exists()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun dengan email ini sudah terdaftar. Silakan login.',
            ]);
        }

        $user = DB::transaction(function () use ($payload) {
            // 1. Create User
            $user = User::create([
                'name' => $payload['name'],
                'email' => $payload['email'],
                'password' => $payload['password'], // already hashed
                'role' => 'couple',
            ]);

            $user->email_verified_at = now();
            $user->save();

            // Default sections
            $defaultSections = Couple::defaultSections();

            // Find default template
            $templateId = Template::where('is_active', true)->value('id')
                ?? Template::where('slug', 'elegant')->value('id');

            // 2. Create Couple profile
            $couple = Couple::create([
                'user_id' => $user->id,
                'template_id' => $templateId,
                'slug' => $payload['slug'],
                'bride_name' => $payload['bride_name'],
                'groom_name' => $payload['groom_name'],
                'wedding_date' => $payload['wedding_date'] ?? null,
                'plan' => 'free',
                'sections_config' => $defaultSections,
                'subscription_expires_at' => now()->addDays(30),
                'show_watermark' => true,
                'is_active' => true,
            ]);

            // 3. Create default theme
            CoupleTheme::create([
                'couple_id' => $couple->id,
                'template_id' => $couple->template_id,
                'primary_color' => '#C49A45',
                'secondary_color' => '#1C1917',
                'accent_color' => '#8b6f47',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('registration_email');

        $couple = $user->couple;

        return redirect()->route('couple.dashboard', ['couple' => $couple->slug])
            ->with('success', 'Selamat datang di TemanHidup! Akun dan undangan Anda telah berhasil dibuat.');
    }

    /**
     * Resend verification OTP code.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('registration_email');

        if (! $email) {
            return redirect()->route('register')->withErrors([
                'email' => 'Silakan lengkapi formulir pendaftaran terlebih dahulu.',
            ]);
        }

        $normalizedEmail = strtolower(trim($email));

        if (! $this->otpService->canResend($normalizedEmail)) {
            $cooldown = $this->otpService->getRemainingCooldown($normalizedEmail);

            return back()->withErrors([
                'otp' => "Harap tunggu {$cooldown} detik sebelum meminta kode baru.",
            ]);
        }

        $record = OtpVerification::where('email', $normalizedEmail)->first();

        if (! $record) {
            return redirect()->route('register')->withErrors([
                'email' => 'Data pendaftaran tidak ditemukan. Silakan isi formulir kembali.',
            ]);
        }

        $otp = $this->otpService->generateOtp($normalizedEmail, $record->payload);

        Mail::to($normalizedEmail)->send(new RegistrationOtpMail($otp, $record->payload['name'] ?? 'Calon Pengantin'));

        return back()->with('status', 'Kode verifikasi baru telah dikirim ke email Anda.');
    }
}
