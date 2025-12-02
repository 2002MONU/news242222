<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    //
    protected $fillable = [
        'headline',
        'title',
        'description',
        'image',
        'status',
        'priority',
        'title_description',
    ];
}
