<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Media;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Media $media)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized, kamu harus login'], 401);
        }

        $like = Like::where('media_id', $media->id)
            ->where('user_id', $user->id)
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'media_id' => $media->id,
                'user_id' => $user->id
            ]);
            $liked = true;
        }

        // ambil ulang count & 2 user pertama
        $count = $media->likes()->count();
        $likedUsers = $media->likes()
            ->with('user:id,name,avatar')
            ->latest()
            ->take(2)
            ->get()
            ->pluck('user')
            ->map(fn ($u) => [
                'name' => $u->name,
                'avatar' => $u->avatar ? asset('storage/'.$u->avatar) : null
            ]);

        return response()->json([
            'liked' => $liked,
            'count' => $count,
            'liked_users' => $likedUsers
        ]);
    }

    public function preview(Media $media)
{
    $count = $media->likes()->count();

    $likedUsers = $media->likes()
        ->with('user:id,name,avatar')
        ->latest()
        ->take(2)
        ->get()
        ->pluck('user')
        ->map(fn ($u) => [
            'name' => $u->name,
            'avatar' => $u->avatar ? asset('storage/'.$u->avatar) : null
        ]);

    $liked = false;
    if (auth()->check()) {
        $liked = $media->likes()
            ->where('user_id', auth()->id())
            ->exists();
    }

    return response()->json([
        'liked' => $liked,
        'count' => $count,
        'liked_users' => $likedUsers
    ]);
}

}
