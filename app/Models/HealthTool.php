<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthTool extends Model
{
    protected $table = 'health_tools';

    protected $fillable = [
        'title',
        'category', 
        'image',
        'links',
        'order',
        'status',
    ];

    protected $casts = [
        'links' => 'array',
        'status' => 'boolean',
        'order' => 'integer',
    ];

    public function getLinksAttribute($value)
    {
        return is_string($value) ? json_decode($value, true) : $value;
    }

    public function setLinksAttribute($value)
    {
        $this->attributes['links'] = is_string($value) ? $value : json_encode($value);
    }
}
