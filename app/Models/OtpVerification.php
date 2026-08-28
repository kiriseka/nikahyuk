<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['email', 'otp_hash', 'payload', 'attempts', 'expires_at'])]
class OtpVerification extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'attempts' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Determine whether the OTP has expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Determine whether maximum attempts reached.
     */
    public function hasExceededMaxAttempts(): bool
    {
        return $this->attempts >= 5;
    }
}
