<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Expiration duration in minutes for password reset links.
     */
    public const TOKEN_EXPIRATION_MINUTES = 60;

    /**
     * Show the form to request a password reset link.
     */
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password reset link to the user's email.
     */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.exists' => 'Alamat email ini tidak terdaftar di TemanHidup.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->firstOrFail();

        $plainToken = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $plainToken,
            'email' => $email,
        ]);

        Mail::to($email)->send(new ResetPasswordMail($resetUrl, $user->name));

        return back()->with('status', 'Tautan untuk mengatur ulang kata sandi telah dikirim ke email Anda.');
    }

    /**
     * Show the form to reset the password via the token link.
     */
    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        $email = $request->query('email');

        if (! $email) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Tautan reset tidak valid. Silakan minta tautan baru.',
            ]);
        }

        $normalizedEmail = strtolower(trim($email));
        $record = DB::table('password_reset_tokens')->where('email', $normalizedEmail)->first();

        if (! $record) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Tautan reset kata sandi tidak valid atau telah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(self::TOKEN_EXPIRATION_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $normalizedEmail)->delete();

            return redirect()->route('password.request')->withErrors([
                'email' => 'Tautan reset kata sandi telah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $normalizedEmail,
        ]);
    }

    /**
     * Reset the user's password using the token.
     */
    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.min' => 'Password baru minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $email = strtolower(trim($validated['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Tautan reset kata sandi tidak valid atau telah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(self::TOKEN_EXPIRATION_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return redirect()->route('password.request')->withErrors([
                'email' => 'Tautan reset kata sandi telah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        if (! Hash::check($validated['token'], $record->token)) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Token reset kata sandi tidak valid. Silakan minta tautan baru.',
            ]);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')
            ->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}
