<section class="mb-12">

  <div class="flex items-center justify-between mb-8">
    <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
      <span class="w-1 h-8 bg-red-600"></span>
      Berita Utama Terkini
    </h2>

    <a class="text-red-600 font-bold hover:text-red-700 flex items-center gap-1 group transition-all" href="#">
      Lihat Semua
      <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">
        arrow_forward
      </span>
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

    @forelse($beritaUtama as $artikel)
      <article class="flex flex-col bg-white border border-gray-200 rounded-lg overflow-hidden group hover:shadow-lg transition-shadow">

        <div class="aspect-video relative overflow-hidden">
          <img
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            src="{{ $artikel->gambar && count($artikel->gambar) > 0 
              ? asset('storage/' . $artikel->gambar[0]) 
              : 'https://via.placeholder.com/400x225?text=' . urlencode($artikel->judul) }}"
            alt="{{ trim(preg_replace('/\s+/', ' ', strip_tags($artikel->judul))) }}"
          />

          <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-sm">
            {{ $artikel->kategori->nama ?? 'Umum' }}
          </span>
        </div>

        <div class="p-4 flex flex-col gap-2">

          <span class="text-xs text-gray-500 font-semibold uppercase">
            {{ $artikel->created_at->diffForHumans() }}
          </span>

          <h3 class="text-lg font-bold text-gray-900 group-hover:text-red-600 transition-colors line-clamp-2">
            {{ trim(preg_replace('/\s+/', ' ', strip_tags($artikel->judul))) }}
          </h3>

          <p class="text-sm text-gray-600 line-clamp-3">
            {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($artikel->isi))),150) }}
          </p>

        </div>

      </article>
    @empty
      <div class="col-span-3 text-center py-8 text-gray-400">
        <p>Belum ada berita utama yang dipublikasikan</p>
      </div>
    @endforelse

  </div>
</section>