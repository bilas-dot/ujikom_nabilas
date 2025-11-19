<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    use HasFactory;

     protected $table = 'staffs';

    protected $fillable = [
        'school_profile_id',
        'name',
        'position',
        'photo',
    ];

    public function schoolProfile()
    {
        return $this->belongsTo(SchoolProfile::class);
    }
}
