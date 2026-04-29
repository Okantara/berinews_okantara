<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    // LIST BERITA
    public function index(Request $request)
    {
        $query = Artikel::with(['kategori', 'user'])->latest();

        // filter kategori
        if ($request->kategori) {
            $query->where('kategori_id', $request->kategori);
        }

        // filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $artikel = $query->paginate(10)->withQueryString();

        return view('admin.news.index', compact('artikel'));
    }

    // EDIT FORM
    public function edit($id)
    {
        $artikel = Artikel::with('tag')->findOrFail($id);
        $kategori = Kategori::all();
        $tag = Tag::all();

        return view('admin.news.edit', compact('artikel', 'kategori', 'tag'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'isi' => 'required',
            'status' => 'required|in:draft,published',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tag' => 'nullable|array'
        ]);

        $artikel = Artikel::findOrFail($id);

        $gambarPath = $artikel->gambar;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarPath = $gambar->store('articles', 'public');
        }

        $artikel->update([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'isi' => $request->isi,
            'gambar' => $gambarPath,
            'status' => $request->status
        ]);

        if ($request->has('tag')) {
            $artikel->tag()->sync($request->tag);
        }

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diupdate');
    }

    // HAPUS
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->tag()->detach();
        $artikel->delete();

        return redirect()->back()
            ->with('success', 'Berita berhasil dihapus');
    }
}
