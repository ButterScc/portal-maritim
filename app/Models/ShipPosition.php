<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipPosition extends Model
{
    protected $fillable = [
        'training_ship_id', 'latitude', 'longitude', 'speed_knots', 'heading', 'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'speed_knots' => 'float',
            'heading' => 'integer',
            'recorded_at' => 'datetime',
        ];
    }

    public function trainingShip(): BelongsTo
    {
        return $this->belongsTo(TrainingShip::class);
    }

    public function getRecordedAtLabelAttribute(): string
    {
        if (! $this->recorded_at) {
            return '';
        }

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $date = $this->recorded_at;
        $time = $date->format('H.i');

        return $date->day.' '.$months[$date->month].' '.$date->year.', '.$time.' WIB';
    }
}
