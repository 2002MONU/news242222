<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarCategory extends Model
{
    //
    //protected $table = "";
    protected $fillable = [
        'navbar_id',
        'name',
        'status',
        'priority',
    ];

    public function navbarcategory(){
        return $this->belongsTo(Navbar::class,'navbar_id','id');
    }
   
}
