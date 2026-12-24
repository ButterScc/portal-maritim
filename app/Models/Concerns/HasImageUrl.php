<?php

namespace App\Models\Concerns;

use App\Support\StoredImage;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        $value = $this->getAttribute('image');

        return StoredImage::url(is_string($value) ? $value : null);
    }
}
