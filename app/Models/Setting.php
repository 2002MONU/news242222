<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_logo',
        'favicon',
        'banner_image',
        'footer_about',
        'contact_email',
        'contact_phone',
        'meta_description',
        'facebook_url',
        'twitter_url',
        'youtube_url',
        'instagram_url',
        'linkedin_url',
    ];

    protected $appends = ['site_logo_url', 'favicon_url', 'banner_image_url'];

    public function getSiteLogoUrlAttribute()
    {
        return $this->site_logo ? asset('storage/' . $this->site_logo) : asset('images/logo.png');
    }

    public function getFaviconUrlAttribute()
    {
        return $this->favicon ? asset('storage/' . $this->favicon) : asset('favicon.ico');
    }

    public function getBannerImageUrlAttribute()
    {
        return $this->banner_image ? asset('storage/' . $this->banner_image) : 'https://24hnews.via-theme.com/img/banner_728x90.jpg';
    }

    public static function getSettings()
    {
        return static::first() ?? static::create([
            'site_name' => 'Asmita Tv news',
            'contact_email' => 'info@domain.com',
            'contact_phone' => '+00 (123) 456 7890',
        ]);
    }
}
