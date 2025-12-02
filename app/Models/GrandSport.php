<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GrandSport extends Model
{
    protected $table = 'grand_sports';

    protected $fillable = [
        'title',
        'slug',
        'heading',
        'by',
        'description',
        'image',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return null;
        }
        $img = $this->image;
        if (Str::startsWith($img, ['http://', 'https://', '/'])) {
            return $img;
        }
        return asset('storage/' . $img);
    }

    /**
     * Handle file upload
     */
    public static function uploadImage($file)
    {
        if (!$file) {
            return null;
        }

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('grand-sports', $filename, 'public');
        
        return $path;
    }

    /**
     * Delete image file
     */
    public function deleteImage()
    {
        if ($this->image && file_exists(storage_path('app/public/' . $this->image))) {
            unlink(storage_path('app/public/' . $this->image));
        }
    }
}