<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'title', 'slug', 'tipe', 'excerpt', 'body', 'image', 'author', 'published_at',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeOfType(Builder $query, string $tipe): Builder
    {
        return $query->where('tipe', $tipe);
    }

    public function getCategoryAttribute(): string
    {
        return $this->tipe === 'pengumuman' ? 'Pengumuman' : 'Berita';
    }

    public function getTypeAttribute(): string
    {
        return $this->tipe;
    }

    public function getDateIsoAttribute(): ?string
    {
        return $this->published_at?->toDateString();
    }

    public function getDateAttribute(): string
    {
        return $this->published_at ? self::formatDateIndonesian($this->published_at) : '';
    }

    public static function formatDateIndonesian(Carbon $date): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $date->day.' '.$months[$date->month].' '.$date->year;
    }
}
