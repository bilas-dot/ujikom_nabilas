<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('auth.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'kelas' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|max:2048', // max 2MB
        ]);

        try {
            // Simpan avatar jika ada upload
            if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    Storage::delete($user->avatar); // hapus avatar lama
                }
                $path = $request->file('avatar')->store('avatars', 'public');
                $validated['avatar'] = $path;
            }

            $user->update($validated);

            session()->flash('success', 'Profil berhasil diperbarui!');
            return back();

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat memperbarui profil.');
            return back()->withInput();
        }
    }
}
