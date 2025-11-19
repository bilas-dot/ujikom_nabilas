<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Media;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request, $media_id)
    {
        $media = Media::findOrFail($media_id);

        $perPage = intval($request->get('per_page', 10));
        $comments = $media->comments()->with('user')->latest()->paginate($perPage);

        return response()->json($comments);
    }
    // Tambah komentar
    public function store(Request $request, $media_id)
    {
        $media = Media::findOrFail($media_id);

        $request->validate([
            'content' => 'required|string|max:500'
        ]);

        $comment = $media->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content
        ]);

        return response()->json($comment, 201);
    }

    // Update komentar (hanya user yang buat)
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $user = $request->user();

        // Hanya user yang buat komentar yang bisa update
        if ($comment->user_id !== $user->id) {
            return response()->json([
                'message' => 'Forbidden: Anda hanya bisa mengedit komentar sendiri'
            ], 403);
        }

        $request->validate([
            'content' => 'required|string|max:500'
        ]);

        $comment->update([
            'content' => $request->content
        ]);

        return response()->json($comment);
    }

    // Hapus komentar
    public function destroy(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $user = $request->user();

        // Admin bisa hapus semua, user hanya bisa hapus komentarnya sendiri
        if ($user->role !== 'admin' && $comment->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden: Anda hanya bisa menghapus komentar sendiri'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Komentar berhasil dihapus']);
    }
}
