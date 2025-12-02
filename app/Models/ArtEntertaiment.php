<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ArtEntertaiment extends Model
{
    protected $table = 'art_entertaiments';

    protected $fillable = [
        'title',
        'heading',
        'slug',
        'by',
        'description',
        'image',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    // Return a full public URL for the image (handles both relative storage paths and absolute URLs)
    
}
