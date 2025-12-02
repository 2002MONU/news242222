<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeGallery extends Model
{
    protected $fillable = [
        'name',
        'link',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
