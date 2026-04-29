<section class="mb-12">
  <div>
    <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center gap-3">
      <span class="w-1 h-8 bg-red-600"></span>
      Berita Terbaru
    </h2>
    <div class="flex flex-col gap-6">
      @forelse($latestNews as $artikel)
        <div class="flex flex-col md:flex-row gap-6 border-b border-gray-200 pb-6 group hover:bg-gray-50 p-2 rounded transition-colors">
          <div class="w-full md:w-48 aspect-video md:aspect-square shrink-0 overflow-hidden rounded-lg">
            <img
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
              src="{{ $artikel->gambar && count($artikel->gambar) > 0 ? asset('storage/' . $artikel->gambar[0]) : 'https://via.placeholder.com/192x192?text=' . urlencode($artikel->judul) }}"
              alt="{{ trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($artikel->judul)))) }}"
            />
          </div>
          <div class="flex flex-col justify-center">
            <span class="text-xs font-bold text-red-600 uppercase mb-2">
              {{ $artikel->kategori->nama ?? 'Umum' }}
            </span>
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-red-600 transition-colors line-clamp-2">
              {{ trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($artikel->judul)))) }}
            </h3>
            <p class="text-sm text-gray-600 line-clamp-2">
              {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($artikel->isi)))),120) }}
            </p>
            <span class="text-xs text-gray-500 mt-3">
              Oleh: {{ $artikel->user->name ?? 'Redaksi' }} • {{ $artikel->created_at->diffForHumans() }}
            </span>
          </div>
        </div>
      @empty
        <div class="text-center py-8 text-gray-400">
          <p>Belum ada berita yang dipublikasikan</p>
        </div>
      @endforelse

      @if($latestNews->count() > 0)
        <div class="mt-8">
          {{ $latestNews->links() }}
        </div>
      @endif
    </div>
  </div>
</section>