<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Iklan;

class HomeController extends Controller
{
    public function index()
    {
        // Berita terbaru (untuk hero section)
        $heroBerita = Artikel::where('status', 'published')
            ->with(['kategori', 'user'])
            ->latest()
            ->first();

        // Trending news (5 berita dengan views tertinggi)
        $trendingNews = Artikel::where('status', 'published')
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        // Berita utama (3 berita terbaru)
        $beritaUtama = Artikel::where('status', 'published')
            ->with(['kategori', 'user'])
            ->latest()
            ->limit(3)
            ->get();

        // Latest news (semua berita dengan pagination)
        $latestNews = Artikel::where('status', 'published')
            ->with(['kategori', 'user'])
            ->latest()
            ->paginate(10);

        // Iklan
        $iklan = Iklan::where('status', 'active')
            ->inRandomOrder()
            ->first();

        return view('pages.home', compact('heroBerita', 'trendingNews', 'beritaUtama', 'latestNews', 'iklan'));
    }
}
