<?php

namespace App\Services;

use App\Models\OtpVerification;
use Illuminate\Support\Facades\Hash;

class OtpVerificationService
{
    /**
     * Cooldown interval in seconds between OTP requests.
     */
    public const RESEND_COOLDOWN_SECONDS = 60;

    /**
     * Expiration duration in minutes for an OTP.
     */
    public const EXPIRATION_MINUTES = 10;

    /**
     * Maximum allowed verification attempts before invalidation.
     */
    public const MAX_ATTEMPTS = 5;

    /**
     * Generate and store a new 6-digit OTP for the given email and registration payload.
     */
    public function generateOtp(string $email, array $payload): string
    {
        $plainOtp = sprintf('%06d', random_int(100000, 999999));

        OtpVerification::updateOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'otp_hash' => Hash::make($plainOtp),
                'payload' => $payload,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(self::EXPIRATION_MINUTES),
            ]
        );

        return $plainOtp;
    }

    /**
     * Verify the submitted OTP against the stored record.
     *
     * @return array{status: string, message?: string, payload?: array<string, mixed>}
     */
    public function verifyOtp(string $email, string $otp): array
    {
        $record = OtpVerification::where('email', strtolower(trim($email)))->first();

        if (! $record) {
            return [
                'status' => 'not_found',
                'message' => 'Sesi OTP tidak ditemukan atau telah kedaluwarsa. Silakan lakukan pendaftaran kembali.',
            ];
        }

        if ($record->isExpired()) {
            $record->delete();

            return [
                'status' => 'expired',
                'message' => 'Kode OTP telah kedaluwarsa. Silakan minta kode baru.',
            ];
        }

        if ($record->hasExceededMaxAttempts()) {
            $record->delete();

            return [
                'status' => 'max_attempts',
                'message' => 'Terlalu banyak percobaan OTP yang salah. Silakan kirim ulang kode baru.',
            ];
        }

        if (! Hash::check($otp, $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = self::MAX_ATTEMPTS - $record->attempts;

            return [
                'status' => 'invalid',
                'message' => $remaining > 0
                    ? "Kode OTP yang Anda masukkan salah. Sisa kesempatan: {$remaining} kali."
                    : 'Kode OTP salah dan batas percobaan telah habis. Silakan kirim ulang kode baru.',
            ];
        }

        $payload = $record->payload;
        $record->delete();

        return [
            'status' => 'success',
            'payload' => $payload,
        ];
    }

    /**
     * Check if a new OTP can be resent based on the cooldown period.
     */
    public function canResend(string $email): bool
    {
        $record = OtpVerification::where('email', strtolower(trim($email)))->first();

        if (! $record) {
            return true;
        }

        return $record->updated_at->diffInSeconds(now()) >= self::RESEND_COOLDOWN_SECONDS;
    }

    /**
     * Get remaining cooldown seconds before a resend is permitted.
     */
    public function getRemainingCooldown(string $email): int
    {
        $record = OtpVerification::where('email', strtolower(trim($email)))->first();

        if (! $record) {
            return 0;
        }

        $elapsed = $record->updated_at->diffInSeconds(now());

        return max(0, self::RESEND_COOLDOWN_SECONDS - $elapsed);
    }
}
