<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Travel extends Model
{
    protected $table = 'travel';

    protected $fillable = [
        'title', 'heading', 'slug', 'description', 'image', 'status', 'priority'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return null;
        }
        $img = $this->image;
        if (Str::startsWith($img, ['http://', 'https://', '/'])) {
            return $img;
        }
        return asset('storage/' . $img);
    }
}

