<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtraNews extends Model
{
    protected $table = 'extra_news';

    protected $fillable = [
        'navbar_id', 'navbar_sub_id', 'title', 'heading', 'slug', 'by', 'description', 'image', 'status', 'priority'
    ];

    protected $casts = [
        'status' => 'boolean',
        'navbar_id' => 'integer',
        'navbar_sub_id' => 'integer',
    ];

    public function navbar()
    {
        return $this->belongsTo(Navbar::class, 'navbar_id');
    }

    public function navbarSub()
    {
        return $this->belongsTo(NavbarCategory::class, 'navbar_sub_id');
    }
}

