<?php

namespace App\Models;

use App\Traits\BelongsToGym;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory, BelongsToGym;

    protected $fillable = [
        'gym_id',
        'name',
        'price',
        'duration_days',
        'description',
        'is_active',
    ];

    /**
     * Get the members for this plan.
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
