<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // GET /api/profile
    public function show(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'kelas' => $user->kelas,
            'avatar' => $user->avatar ? url(Storage::url($user->avatar)) : null,
        ]);
    }

    // POST /api/profile
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|required|string',
            'password' => 'sometimes|min:8',
            'kelas' => 'sometimes|string|nullable',
            'avatar' => 'sometimes|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        if ($request->has('name')) $user->name = $request->name;
        if ($request->has('password')) $user->password = Hash::make($request->password);
        if ($request->has('kelas')) $user->kelas = $request->kelas;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::delete($user->avatar); // hapus avatar lama
            }
            $user->avatar = $request->file('avatar')->store('avatars');
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'kelas' => $user->kelas,
                'avatar' => $user->avatar ? url(Storage::url($user->avatar)) : null,
            ]
        ]);
    }
}
