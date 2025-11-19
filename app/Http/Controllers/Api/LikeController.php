<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, $id)
    {
        $media = Media::with('likes.user')->findOrFail($id);
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // cek apakah user sudah like
        $like = $media->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $media->likes()->create([
                'user_id' => $user->id
            ]);
            $liked = true;
        }

        // ambil total likes dan 2 user terakhir yang like (untuk preview)
        $count = $media->likes()->count();

        $likedUsers = $media->likes()
            ->with('user')
            ->latest()
            ->take(2)
            ->get()
            ->map(function ($l) {
                return [
                    'id' => $l->user->id,
                    'name' => $l->user->name,
                    'avatar' => $l->user->avatar ? asset('storage/' . $l->user->avatar) : null,
                ];
            })
            ->values();

        return response()->json([
            'liked' => $liked,
            'count' => $count,
            'liked_users' => $likedUsers,
        ]);
    }
}
