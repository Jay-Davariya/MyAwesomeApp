<?php

namespace App\Traits;

use App\Models\Gym;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToGym
{
    /**
     * Flag to prevent infinite recursion during gym scope application.
     */
    protected static $isApplyingGymScope = false;

    /**
     * Boot the trait to apply the global GymScope.
     */
    protected static function booted()
    {
        static::addGlobalScope('gym', function (Builder $builder) {
            // Prevent infinite recursion if we're already resolving the gym/user
            if (static::$isApplyingGymScope) {
                return;
            }

            static::$isApplyingGymScope = true;

            try {
                // Try to resolve user from available guards
                $user = null;
                if (Auth::hasUser()) {
                    $user = Auth::user();
                } elseif (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                }

                if ($user) {
                    // Super Admin bypasses gym isolation
                    if ($user->hasRole('super-admin')) {
                        return;
                    }

                    // Standard users are restricted to their assigned gym
                    if ($user->gym_id) {
                        $builder->where($builder->getModel()->getTable() . '.gym_id', $user->gym_id);
                    }
                }
            } catch (\Exception $e) {
                // Fallback for edge cases (e.g., during seeding or migrations)
            } finally {
                static::$isApplyingGymScope = false;
            }
        });

        // Automatically set gym_id when creating a new record
        static::creating(function ($model) {
            if (!static::$isApplyingGymScope) {
                static::$isApplyingGymScope = true;
                try {
                    $user = Auth::user() ?: Auth::guard('api')->user();
                    if ($user && !$model->gym_id) {
                        $model->gym_id = $user->gym_id;
                    }
                } finally {
                    static::$isApplyingGymScope = false;
                }
            }
        });
    }

    /**
     * Relationship to the Gym.
     */
    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }
}
