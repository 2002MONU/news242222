<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthNew extends Model
{
    protected $table = 'health_news';

    protected $fillable = [
        'title',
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
