  {{-- IKLAN SECTION --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    {{-- IKLAN 1 --}}
    @if($iklan)
      <div class="aspect-[16/9] flex items-center justify-center border border-gray-200 rounded-lg overflow-hidden bg-white shadow-sm">

        @if($iklan->gambar)
          <img 
            src="{{ asset('storage/' . $iklan->gambar) }}" 
            alt="{{ $iklan->judul }}" 
            class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
          >
        @else
          <div class="text-center p-3">
            <p class="font-semibold text-gray-900 text-sm">
              {{ $iklan->judul }}
            </p>
            @if($iklan->deskripsi)
              <p class="text-xs text-gray-600 mt-1">
                {{ $iklan->deskripsi }}
              </p>
            @endif
          </div>
        @endif

      </div>
    @endif

    {{-- IKLAN 2 --}}
    <div class="aspect-[16/9] flex items-center justify-center bg-gray-100 border border-dashed border-gray-300 rounded-lg">
      <div class="text-center">
        <span class="material-symbols-outlined text-gray-400 text-3xl block mb-1">
          ads_click
        </span>
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">
          Iklan
        </p>
      </div>
    </div>

    {{-- IKLAN 3 --}}
    <div class="aspect-[16/9] flex items-center justify-center bg-gray-100 border border-dashed border-gray-300 rounded-lg">
      <div class="text-center">
        <span class="material-symbols-outlined text-gray-400 text-3xl block mb-1">
          ads_click
        </span>
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">
          Iklan
        </p>
      </div>
    </div>

  </div>

</section>