<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorldWide24 extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'date',
        'desciption',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
