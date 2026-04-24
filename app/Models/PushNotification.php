<?php

namespace App\Models;

use App\Traits\BelongsToGym;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PushNotification extends Model
{
    use HasFactory, SoftDeletes, BelongsToGym;

    // -------------------------------------------------------------------------
    // Constants
    // -------------------------------------------------------------------------

    const TYPE_GENERAL       = 'general';
    const TYPE_PROMOTIONAL   = 'promotional';
    const TYPE_TRANSACTIONAL = 'transactional';
    const TYPE_ALERT         = 'alert';

    const STATUS_PENDING   = 'pending';
    const STATUS_SENT      = 'sent';
    const STATUS_FAILED    = 'failed';
    const STATUS_SCHEDULED = 'scheduled';

    const TARGET_ALL      = 'all';
    const TARGET_SPECIFIC = 'specific';

    // -------------------------------------------------------------------------
    // Fillable & Casts
    // -------------------------------------------------------------------------

    protected $fillable = [
        'gym_id',
        'title',
        'message',
        'image_url',
        'type',
        'status',
        'target',
        'target_user_ids',
        'scheduled_at',
        'sent_at',
        'sent_count',
        'failed_count',
        'error_log',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at'      => 'datetime',
        'sent_count'   => 'integer',
        'failed_count' => 'integer',
    ];

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', self::STATUS_SCHEDULED)
                     ->where('scheduled_at', '<=', now());
    }

    public function scopeSent($query)
    {
        return $query->where('status', self::STATUS_SENT);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isScheduled(): bool
    {
        return $this->status === self::STATUS_SCHEDULED && $this->scheduled_at !== null;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function markAsSent(int $sentCount = 0): void
    {
        $this->update([
            'status'     => self::STATUS_SENT,
            'sent_at'    => now(),
            'sent_count' => $sentCount,
        ]);
    }

    public function markAsFailed(string $errorLog = ''): void
    {
        $this->update([
            'status'    => self::STATUS_FAILED,
            'error_log' => $errorLog,
        ]);
    }

    /**
     * Get target user IDs as an array.
     */
    public function getTargetUserIdsArrayAttribute(): array
    {
        if (empty($this->target_user_ids)) {
            return [];
        }

        return array_filter(array_map('trim', explode(',', $this->target_user_ids)));
    }

    /**
     * Status badge color for UI.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_SENT      => 'green',
            self::STATUS_FAILED    => 'red',
            self::STATUS_SCHEDULED => 'blue',
            default                => 'yellow', // pending
        };
    }

    /**
     * Type badge color for UI.
     */
    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_PROMOTIONAL   => 'purple',
            self::TYPE_TRANSACTIONAL => 'indigo',
            self::TYPE_ALERT         => 'red',
            default                  => 'gray', // general
        };
    }
}
