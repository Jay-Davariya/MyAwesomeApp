<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gym extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'owner_name',
        'email',
        'phone',
        'subscription_ends_at',
        'plan',
    ];

    protected $casts = [
        'subscription_ends_at' => 'date',
    ];

    /**
     * Users belonging to this gym.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Members registered in this gym.
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
