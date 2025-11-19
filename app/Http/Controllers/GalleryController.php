<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use App\Models\Category;

use App\Models\Album;

use App\Models\Media;



class GalleryController extends Controller
{

    // Halaman utama gallery: list kategori

    public function index()
    {
        $albums = Album::with('category', 'media')->latest()->get();
        return view('gallery.index', compact('albums'));
    }
    public function show($id)
    {
        $album = Album::with([
            'media' => function ($q) {
                $q->where('status', 'approved')->latest();
            },
            'media.user',
            'media.comments.user',
            'media.likes',
            'category'
        ])
            ->findOrFail($id);

        // attach liked_by_auth
        $authId = auth()->id();
        foreach ($album->media as $m) {
            $m->liked_by_auth = $authId ? $m->likes->contains('user_id', $authId) : false;
        }

        return view('gallery.show', compact('album'));
    }


}
