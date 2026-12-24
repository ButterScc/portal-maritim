<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingShip extends Model
{
    protected $fillable = [
        'name', 'slug', 'code', 'token_hash', 'is_active', 'planned_route',
    ];

    protected $hidden = ['token_hash'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'planned_route' => 'array',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainingShipSchedule::class);
    }

    public function positions(): HasMany
    {
        return $this->hasMany(ShipPosition::class);
    }

    public function latestPosition(): HasOne
    {
        return $this->hasOne(ShipPosition::class)->latestOfMany('recorded_at');
    }
}
