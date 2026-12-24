<?php

namespace App\Models;

use App\Support\StoredImage;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['key', 'title', 'content'];

    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        $content = $this->content;
        $photo = is_array($content) ? ($content['photo'] ?? null) : null;

        return StoredImage::url(is_string($photo) ? $photo : null);
    }
}
