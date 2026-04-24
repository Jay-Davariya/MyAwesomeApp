<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Traits\BelongsToGym;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles, BelongsToGym;
    
    /**
     * Force the use of the 'web' guard for Spatie permissions.
     * This unifies the permission system across Web and API contexts.
     */
    protected $guard_name = 'web';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'gym_id',
        'name',
        'email',
        'status',
        'avatar',
        'password',
        'otp_code',
        'otp_expires_at',
        'is_otp_verified',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at'       => 'datetime',
            'otp_expires_at'          => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password'                => 'hashed',
            'is_otp_verified'         => 'boolean',
        ];
    }

    /**
     * Get the URL for the user's avatar.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // Return a UI-avatars placeholder if no avatar is set
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    // -------------------------------------------------------------------------
    // 2FA Helpers
    // -------------------------------------------------------------------------

    /**
     * Check if 2FA is fully enabled and confirmed for this user.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return ! is_null($this->two_factor_confirmed_at);
    }

    // -------------------------------------------------------------------------
    // JWT Interface Methods
    // -------------------------------------------------------------------------

    /**
     * Get the identifier that will be stored in the JWT subject claim.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return a key-value array of arbitrary claims to add to the JWT payload.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'name'  => $this->name,
            'email' => $this->email,
        ];
    }

    // -------------------------------------------------------------------------
    // OTP Helpers
    // -------------------------------------------------------------------------

    /**
     * Generate and store a new OTP for this user.
     * Uses static OTP (123456) in local env, random in production.
     */
    public function generateOtp(): string
    {
        $otp = app()->isLocal() ? '123456' : (string) random_int(100000, 999999);

        $this->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        return $otp;
    }

    /**
     * Check if the given OTP is valid and not expired.
     */
    public function isValidOtp(string $otp): bool
    {
        return $this->otp_code === $otp &&
               $this->otp_expires_at &&
               $this->otp_expires_at->isFuture();
    }

    // -------------------------------------------------------------------------
    // Visual Helpers (Badges)
    // -------------------------------------------------------------------------

    /**
     * Get HTML badge for the account status.
     */
    public function getStatusBadgeAttribute(): string
    {
        $color = match($this->status) {
            'active'    => 'green',
            'inactive'  => 'gray',
            'suspended' => 'red',
            default     => 'blue',
        };

        $icon = match($this->status) {
            'active'    => 'fa-check-circle',
            'suspended' => 'fa-ban',
            default     => 'fa-info-circle',
        };

        return sprintf(
            '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-%s-100 text-%s-700 border border-%s-200 capitalize"><i class="fas %s text-[10px]"></i> %s</span>',
            $color, $color, $color, $icon, $this->status ?: 'Active'
        );
    }

    /**
     * Get HTML badge for the OTP verification status.
     */
    public function getOtpStatusBadgeAttribute(): string
    {
        if ($this->is_otp_verified) {
            return '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase tracking-tighter"><i class="fas fa-shield-check"></i> Verified</span>';
        }

        return '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-50 text-gray-500 border border-gray-100 uppercase tracking-tighter"><i class="fas fa-clock"></i> Pending</span>';
    }

    /**
     * Clear the OTP after successful verification.
     */
    public function clearOtp(): void
    {
        $this->update([
            'otp_code'        => null,
            'otp_expires_at'  => null,
            'is_otp_verified' => true,
        ]);
    }

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function deviceTokens(): HasMany
    {
        return $this->hasMany(DeviceToken::class);
    }

    /**
     * The gym membership profile associated with this user.
     */
    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }
}
