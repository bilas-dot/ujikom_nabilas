<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = ['home_setting_id', 'name', 'logo'];

    public function homeSetting()
    {
        return $this->belongsTo(HomeSetting::class);
    }
}
