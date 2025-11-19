<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    // Tampilkan form upload media
    public function uploadForm(Request $request)
{
    $albums = Album::all();

    $query = Media::where('user_id', auth()->id());

    // Filter album jika ada
    if ($request->has('filter_album') && $request->filter_album != '') {
        $query->where('album_id', $request->filter_album);
    }

    // Pagination 10 media per halaman
    $medias = $query->with('album')->orderBy('created_at', 'desc')->paginate(10);

    return view('guru.upload', compact('albums', 'medias'));
}


    // Proses upload media
    public function uploadStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'album_id' => 'required|exists:albums,id',
            'file' => 'required|mimes:jpg,jpeg,png,mp4|max:20480', // max 20MB
            'caption' => 'nullable|string',
            'tags' => 'nullable|string',
        ]);

        $path = $request->file('file')->store('media', 'public');

        Media::create([
            'title' => $request->title,
            'album_id' => $request->album_id,
            'user_id' => auth()->id(),
            'file_path' => $path,
            'caption' => $request->caption,
            'tags' => $request->tags,
            'status' => 'pending', // default pending
        ]);

        return redirect()->route('guru.upload.form')->with('success', 'Media berhasil diupload dan menunggu persetujuan admin.');
    }

    // Hapus media
    public function deleteMedia($id)
    {
        $media = Media::findOrFail($id);

        // Pastikan hanya pemilik yang bisa menghapus
        if ($media->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus media ini.');
        }

        // Hapus file fisik
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        // Hapus data dari database
        $media->delete();

        return redirect()->route('guru.upload.form')->with('success', 'Media berhasil dihapus.');
    }
}
