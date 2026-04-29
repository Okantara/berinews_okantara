<div class="bg-slate-50 p-6 rounded-lg flex flex-col h-full border border-gray-200">
  <h3 class="text-lg font-bold text-red-600 mb-4 flex items-center gap-2">
    <span class="material-symbols-outlined">trending_up</span>
    Trending Now
  </h3>

  <div class="flex flex-col gap-3">
    @forelse($trending as $index => $berita)
      <div class="flex gap-4 items-start border-b border-gray-200 pb-3 last:border-0">
        <span class="text-2xl font-black text-gray-300 italic flex-shrink-0">
          {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
        </span>
        <a class="font-semibold text-gray-900 hover:text-red-600 transition-colors line-clamp-2" href="#">
          {{ trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($berita->judul)))) }}
        </a>
      </div>
    @empty
      <p class="text-center text-gray-400 py-8">Belum ada berita trending</p>
    @endforelse
  </div>
</div>