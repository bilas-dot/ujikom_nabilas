<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;
use App\Models\SchoolProfile;
use App\Models\ProfileSekolah;
use App\Models\Testimonial;
use App\Models\News;
use App\Models\Album;
use App\Models\Partner;
use App\Models\HeroImage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $setting = HomeSetting::first(); // data pengaturan umum
        $profile = SchoolProfile::first(); // data visi & misi
        $testimonials = Testimonial::latest()->get();
        $news = News::where('status', 'published')->latest()->take(3)->get();
        $albums = Album::with('media')->latest()->take(8)->get(); // ambil 8 album terbaru beserta media
        $partners = Partner::latest()->get();
        $heroImages = HeroImage::latest()->get(); // ambil hero images

        return view('welcome', compact('setting', 'profile', 'testimonials', 'news', 'albums', 'partners', 'heroImages'));
    }
}
