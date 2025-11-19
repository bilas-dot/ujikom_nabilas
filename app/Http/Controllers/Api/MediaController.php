<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index()
    {
        return response()->json(Media::with(['album', 'user'])->get());
    }

    public function show($id)
    {
        $media = Media::with(['album', 'user', 'comments', 'likes'])->findOrFail($id);
        return response()->json($media);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'album_id' => 'required|exists:albums,id',
            'file' => 'required|file|mimes:jpg,jpeg,png,mp4|max:10240',
            'caption' => 'nullable|string',
            'tags' => 'nullable|string'
        ]);

        // Upload file
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('media', 'public'); // simpan di storage/app/public/media
        } else {
            return response()->json(['message' => 'File tidak ditemukan'], 400);
        }

        $user = $request->user();

        // Status otomatis: admin = approved, guru = pending
        $status = $user->role === 'admin' ? 'approved' : 'pending';

        $media = Media::create([
            'title' => $request->title,
            'album_id' => $request->album_id,
            'user_id' => $user->id,
            'file_path' => $filePath,
            'caption' => $request->caption,
            'tags' => $request->tags,
            'status' => $status,
        ]);

        return response()->json($media, 201);
    }

    public function approve($id)
    {
        $media = Media::findOrFail($id);
        $media->status = 'approved';
        $media->save();
        return response()->json(['message' => 'Media approved']);
    }

    public function update(Request $request, $id)
    {
        $media = Media::findOrFail($id);
        $user = $request->user();

        // Guru hanya bisa update media miliknya sendiri
        if ($user->role === 'guru' && $media->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden: Anda hanya bisa update media sendiri'], 403);
        }

        // Validasi
        $request->validate([
            'title' => 'required|string',
            'album_id' => 'required|exists:albums,id',
            'caption' => 'nullable|string',
            'tags' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:10240',
        ]);

        // Ambil semua field kecuali file
        $data = $request->except('file');

        // Handle file upload
        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($media->file_path) {
                Storage::delete($media->file_path);
            }

            // Upload file baru
            $data['file_path'] = $request->file('file')->store('media', 'public');
        }

        // Update media
        $media->update($data);

        // Refresh model
        $media->refresh();

        return response()->json($media);
    }




    public function destroy($id)
    {
        $media = Media::findOrFail($id);
        $user = auth()->user();

        // Admin bisa hapus semua
        // Guru hanya bisa hapus media miliknya
        if ($user->role === 'guru' && $media->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden: Anda hanya bisa menghapus media sendiri'], 403);
        }

        // Hapus file jika ada
        if ($media->file_path) {
            Storage::delete($media->file_path);
        }

        $media->delete();
        return response()->json(['message' => 'Media deleted']);
    }

}
