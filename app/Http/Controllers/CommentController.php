<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Media;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Media $media)
    {
        $comments = $media->comments()->with('user')->latest()->get();
        return response()->json($comments);
    }

    public function store(Request $request, Media $media)
    {
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized, kamu harus login'], 401);
        }

        $comment = Comment::create([
            'media_id' => $media->id,
            'user_id' => $user->id,
            'content' => $request->input('content')
        ]);

        return response()->json($comment->load('user'));
    }

    public function destroy(Comment $comment)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // hanya admin atau pemilik komentar yang boleh hapus
    if ($user->id !== $comment->user_id && $user->role !== 'admin') {
    return response()->json(['message' => 'Forbidden'], 403);
}


    $comment->delete();
    return response()->json(['message' => 'Comment deleted']);
}

}
