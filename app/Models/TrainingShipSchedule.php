<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingShipSchedule extends Model
{
    protected $fillable = [
        'training_ship_id', 'maritime_course_id', 'departure_port', 'destination',
        'departure_date', 'return_date', 'quota', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'quota' => 'integer',
        ];
    }

    public function trainingShip(): BelongsTo
    {
        return $this->belongsTo(TrainingShip::class);
    }

    public function maritimeCourse(): BelongsTo
    {
        return $this->belongsTo(MaritimeCourse::class);
    }

    public function getShipSlugAttribute(): ?string
    {
        return $this->trainingShip?->slug;
    }

    public function getShipNameAttribute(): ?string
    {
        return $this->trainingShip?->name;
    }

    public function getShipCodeAttribute(): ?string
    {
        return $this->trainingShip?->code;
    }

    public function getCourseTitleAttribute(): ?string
    {
        return $this->maritimeCourse?->title;
    }

    public function getDepartureDateLabelAttribute(): string
    {
        return $this->departure_date ? $this->formatDate($this->departure_date) : '';
    }

    public function getReturnDateLabelAttribute(): string
    {
        return $this->return_date ? $this->formatDate($this->return_date) : '';
    }

    public function getDepartureDateIsoAttribute(): ?string
    {
        return $this->departure_date?->toDateString();
    }

    public function getReturnDateIsoAttribute(): ?string
    {
        return $this->return_date?->toDateString();
    }

    private function formatDate(Carbon $date): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $date->day.' '.$months[$date->month].' '.$date->year;
    }
}
