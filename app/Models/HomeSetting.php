<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'logo',
        'address',
        'email',
        'phone',
        'working_hours',
        'maps_embed_code',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'tiktok_url',
        'x_url',
    ];

    public function heroImages()
    {
        return $this->hasMany(HeroImage::class);
    }

    public function partners()
    {
        return $this->hasMany(Partner::class);
    }
}
