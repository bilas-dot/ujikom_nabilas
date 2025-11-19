<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    // Menampilkan semua berita yang published
    public function index()
    {
        $news = News::where('status', 'published')
            ->latest()
            ->paginate(6); // bisa diubah jumlah per halaman

        return view('news.index', compact('news'));
    }

    // Menampilkan detail berita
    public function show(News $news)
{
    // =======================
    // Update views (1 akun = 1 view)
    // =======================
    $viewedNews = session()->get('viewed_news', []);

    if (!in_array($news->id, $viewedNews)) {
        $news->increment('views');

        $viewedNews[] = $news->id;
        session()->put('viewed_news', $viewedNews);
    }

    // =======================
    // Sidebar berita lainnya
    // =======================
    $otherNews = News::where('id', '!=', $news->id)
                     ->latest()
                     ->take(5)
                     ->get();

    // =======================
    // Previous & Next news
    // =======================
    $previous = News::where('id', '<', $news->id)->orderBy('id', 'desc')->first();
    $next     = News::where('id', '>', $news->id)->orderBy('id', 'asc')->first();

    return view('news.show', compact('news', 'otherNews', 'previous', 'next'));
}



}
