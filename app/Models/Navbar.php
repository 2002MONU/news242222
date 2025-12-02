<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navbar extends Model
{
    //
    protected $fillable = ['name', 'status', 'priority'];

    public function navbar()
    {
        return $this->hasMany(NavbarCategory::class);
    }

    public function activeCategories()
{
    return $this->hasMany(NavbarCategory::class, 'navbar_id')
                ->where('status', 1)
                ->orderBy('priority');
}

}
