<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Album;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Album::with('category')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string'
        ]);

        // Simpan album
        $album = Album::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
        ]);

        return response()->json($album, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $album = Album::with('category', 'media')->findOrFail($id);
        return response()->json($album);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $album = Album::findOrFail($id);

        $request->validate([
            'title' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string'
        ]);

        $album->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
        ]);

        return response()->json($album);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $album = Album::findOrFail($id);
        $album->delete();

        return response()->json(['message' => 'Album deleted']);
    }
}
