<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use Illuminate\Support\Str;

class TagController extends Controller
{
    // tampil halaman
    public function index()
    {
        $tag = Tag::latest()->get();
        return view('admin.tag.index', compact('tag'));
    }

    // simpan tag
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255'
        ]);

        Tag::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama)
        ]);

        return redirect()->back()->with('success', 'Tag berhasil ditambahkan');
    }

    // update tag
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255'
        ]);

        $tag = Tag::findOrFail($id);

        $tag->update([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama)
        ]);

        return redirect()->back()->with('success', 'Tag berhasil diupdate');
    }

    // hapus tag
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()->back()->with('success', 'Tag berhasil dihapus');
    }
}