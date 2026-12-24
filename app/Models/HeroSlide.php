<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'eyebrow', 'title', 'description', 'image', 'image_alt',
        'caption_title', 'caption_sub', 'primary_label', 'primary_route',
        'secondary_label', 'secondary_route', 'sort_order', 'is_active',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
