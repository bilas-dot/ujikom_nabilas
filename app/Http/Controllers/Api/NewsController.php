<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return response()->json(
            News::with('user:id,name')->latest()->get()
        );
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'title'   => 'required|string|max:255',
        'content' => 'required|string',
        'image'   => 'nullable|file|image|max:2048',
        'status'  => 'nullable|in:draft,published,archived',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('news', 'public');
    }

    // Ambil user_id dari auth, fallback ke 1 (admin default)
    $validated['user_id'] = auth()->id() ?? 1;

    $news = News::create($validated);

    return response()->json($news, 201);
}


    public function show(News $news)
    {
        return response()->json($news->load('user'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title'   => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'image'   => 'nullable|file|image|max:2048',
            'status'  => 'nullable|in:draft,published,archived',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        return response()->json($news);
    }

    public function destroy(News $news)
    {
        $news->delete();

        return response()->json(null, 204);
    }
}
