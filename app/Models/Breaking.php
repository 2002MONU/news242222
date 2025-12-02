<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Breaking extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'description',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
