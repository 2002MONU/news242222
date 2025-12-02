<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LatestNew extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
