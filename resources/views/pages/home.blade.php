@extends('layouts.app')

@section('content')

<div class="mb-12">
  {{-- HERO --}}
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">
    <div class="lg:col-span-8 relative group overflow-hidden rounded-lg">
      <div class="w-full h-full overflow-hidden">
          <img 
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              src="{{ $heroBerita && $heroBerita->gambar && count($heroBerita->gambar) > 0 
                  ? asset('storage/' . $heroBerita->gambar[0]) 
                  : 'https://lh3.googleusercontent.com/aida-public/AB6AXuA3G1Bz6uUYS-_42Ah18qIfWEYnHV5IGl5j0HJthpVDek5Vmj_3uqlmjz-9oaJ9GBmjLtMHaEiTIwdsNp731t2luJYMMsNWNaaoSFEODI42MtgRiscvYfxzAiLibJKOvEeyb8DAOIHgvYNvfTSNtrTx5AHIazY1DgaJc7LhPWVviurlGTE3WCbMFeD5N0Y98mG08gVIXLSWykF9SEhArKKpRx5x1vLSF87nZc01FMLMMn_XcUyXSzA7sBfxaUZh3BSfC04JESXzOGs' }}"
              alt="Hero Image"
          />
      </div>

      <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent flex flex-col justify-end p-8">
        @if($heroBerita)
          <span class="inline-block bg-red-600 text-white text-xs uppercase font-bold px-3 py-1 mb-4 rounded-sm w-fit">
            {{ $heroBerita->kategori->nama ?? 'Umum' }}
          </span>

          <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4 max-w-2xl line-clamp-3">
            {{ trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($heroBerita->judul)))) }}
          </h1>

          <p class="text-base text-white/80 max-w-xl line-clamp-2">
            {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($heroBerita->isi)))),150) }}
          </p>
        @endif
      </div>
    </div>

    {{-- TRENDING + ADS --}}
    <div class="lg:col-span-4 flex flex-col gap-8">
      @include('components.trending', ['trending' => $trendingNews])
    </div>
  </section>

  {{-- Iklan --}}
  @include('components.ads', ['iklan' => $iklan])

  {{-- BERITA UTAMA --}}
  @include('components.berita-utama', ['beritaUtama' => $beritaUtama])

  {{-- LATEST NEWS --}}
  @include('components.latest-news', ['latestNews' => $latestNews])
</div>

@endsection