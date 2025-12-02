<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorldNew extends Model
{
    //
    protected $fillable = [ 
        "heading","title","description","image","priority","status","slug",   
        ];

    protected $casts = [
        'status' => 'boolean',
    ];

}