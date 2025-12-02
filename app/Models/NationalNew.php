<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NationalNew extends Model
{
    // Allow mass assignment
    protected $fillable = [
        'heading','title','slug','description','image','status','priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
