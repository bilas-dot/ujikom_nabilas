<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use App\Models\Staff;

class AboutController extends Controller
{
    public function about()
    {
        $profile = SchoolProfile::first(); // ambil 1 data profile
        $staffs = Staff::all(); // ambil semua staff

        return view('about-us.index', compact('profile', 'staffs'));
    }
}
