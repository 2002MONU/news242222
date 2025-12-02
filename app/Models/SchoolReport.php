<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolReport extends Model
{
    protected $table = 'school_reports';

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
