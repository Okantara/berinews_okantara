<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;

class LandingPageController extends Controller
{
    public function index()
    {
        // ambil artikel terbaru untuk ticker (breaking news)
        $breakingText = Artikel::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->pluck('judul')
            ->implode(' — ');

        return view('pages.home', compact('breakingText'));
    }
}