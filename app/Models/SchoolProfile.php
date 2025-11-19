<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'vision',
        'mission',
        'history',
    ];

    public function staffs()
    {
        return $this->hasMany(Staff::class);
    }
}
