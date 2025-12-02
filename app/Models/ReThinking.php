<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReThinking extends Model
{
    protected $fillable = [
        'title',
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
}
