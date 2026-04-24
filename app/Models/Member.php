<?php

namespace App\Models;

use App\Traits\BelongsToGym;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory, BelongsToGym;

    protected $fillable = [
        'gym_id',
        'user_id',
        'name',
        'phone',
        'email',
        'photo',
        'plan_id',
        'start_date',
        'end_date',
        'status',
        'address',
        'emergency_contact',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * The login account associated with this member.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The plan this member belongs to.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * The payments made by this member.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * The attendance records for this member.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    // =========================================================================
    // LOGIC & UTILITIES
    // =========================================================================

    /**
     * Calculate and set the end_date based on the plan's duration.
     * This can be called before saving in a Controller or Observer.
     */
    public function calculateEndDate(): void
    {
        if ($this->plan && $this->start_date) {
            $this->end_date = Carbon::parse($this->start_date)
                ->addDays($this->plan->duration_days);
        }
    }

    /**
     * Check if the membership is currently expired.
     */
    public function isExpired(): bool
    {
        return $this->end_date && $this->end_date->isPast();
    }

    /**
     * Scope a query to only include active members.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
                     ->where('end_date', '>=', now()->toDateString());
    }

    /**
     * Scope a query to only include expired members.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('status', 'expired')
                     ->orWhere('end_date', '<', now()->toDateString());
    }

    // -------------------------------------------------------------------------
    // Visual Helpers (Badges)
    // -------------------------------------------------------------------------

    /**
     * Get HTML badge for the final membership status (including expiration logic).
     */
    public function getStatusBadgeAttribute(): string
    {
        $isExpired = $this->isExpired();
        
        // Logical rule: If date is passed, it is EXPIRED regardless of DB status column.
        // If date is not passed, it follows DB status column ('active' or 'expired' or 'suspended').
        if ($isExpired) {
            return '<span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100 uppercase tracking-wider"><i class="fas fa-clock"></i> Expired</span>';
        }

        $color = match($this->status) {
            'active'    => 'green',
            'suspended' => 'red',
            'expired'   => 'red', // Manually set to expired
            default     => 'gray',
        };

        $icon = match($this->status) {
            'active'    => 'fa-check-circle',
            'suspended' => 'fa-ban',
            default     => 'fa-info-circle',
        };

        return sprintf(
            '<span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-%s-600 bg-%s-50 px-2.5 py-1 rounded-full border border-%s-100 uppercase tracking-wider"><i class="fas %s"></i> %s</span>',
            $color, $color, $color, $icon, $this->status ?: 'Active'
        );
    }
    /**
     * Check if this member has an associated user account for the app.
     */
    public function hasAppAccess(): bool
    {
        return !is_null($this->user_id);
    }
}
