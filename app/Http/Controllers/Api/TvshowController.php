<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TvShowController extends Controller
{
    // Ambil hanya daftar kartun milik akun yang sedang login (GET /api/tv-shows)
    public function index(Request $request)
    {
        $shows = $request->user()->tvShows()->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $shows,
        ]);
    }

    // Tambah kartun baru otomatis terikat ke akun yang sedang login (POST /api/tv-shows)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'subtitle' => 'required|string',
            'channel' => 'required|string',
            'category' => 'required|string',
            'rating' => 'nullable|string',
            'seasons' => 'nullable|string',
            'image_url' => 'required|string',
            'description' => 'required|string',
            'episodes' => 'required|array',
        ]);

        $show = $request->user()->tvShows()->create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $show,
        ], 201);
    }

    // Lihat 1 kartun milik akun yang sedang login (GET /api/tv-shows/{id})
    public function show(Request $request, $id)
    {
        $show = $request->user()->tvShows()->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $show,
        ]);
    }

    // Ubah kartun milik akun yang sedang login (PUT /api/tv-shows/{id})
    public function update(Request $request, $id)
    {
        $show = $request->user()->tvShows()->findOrFail($id);
        $show->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $show,
        ]);
    }

    // Hapus kartun milik akun yang sedang login (DELETE /api/tv-shows/{id})
    public function destroy(Request $request, $id)
    {
        $show = $request->user()->tvShows()->findOrFail($id);
        $show->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus',
        ]);
    }
}