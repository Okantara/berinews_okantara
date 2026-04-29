<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TulisBeritaController extends Controller
{
    // FORM CREATE
    public function index()
    {
        $kategori = Kategori::all();
        $tag = Tag::all();

        return view('admin.tulisberita.index', compact('kategori', 'tag'));
    }

    // SIMPAN BERITA
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'isi' => 'required',
            'status' => 'required|in:draft,published',

            // MULTIPLE IMAGE VALIDATION
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',

            'tag' => 'nullable|array'
        ]);

        // UPLOAD MULTIPLE GAMBAR
        $gambarPaths = [];

        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $gambarPaths[] = $file->store('articles', 'public');
            }
        }

        // SIMPAN ARTIKEL
        $artikel = Artikel::create([
            'user_id' => Auth::id(), // writer login
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'isi' => $request->isi,
            'gambar' => json_encode($gambarPaths), // multiple images
            'status' => $request->status,
            'views' => 0
        ]);

        // TAG
        if ($request->filled('tag')) {
            $artikel->tag()->attach($request->tag);
        }

        $message = $request->status === 'published'
            ? 'Berita berhasil dipublikasikan'
            : 'Berita berhasil disimpan sebagai draf';

        return redirect()->route('admin.news.index')
            ->with('success', $message);
    }
}