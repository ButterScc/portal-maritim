<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasImageUrl;

    protected $fillable = ['name', 'description', 'icon', 'image', 'sort_order'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }
}
