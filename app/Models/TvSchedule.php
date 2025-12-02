<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TvSchedule extends Model
{
    protected $table = 'tv_schedules';

    protected $fillable = [
        'title', 'slug', 'link', 'time', 'date', 'description', 'image', 'status', 'priority'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];
}
