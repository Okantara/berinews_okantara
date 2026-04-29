<nav
  class="fixed top-0 w-full z-50 bg-white border-b-2 border-gray-100 shadow-sm"
>
  <div class="flex justify-between items-center h-16 max-w-7xl mx-auto px-6 w-full">
    <div class="text-2xl font-black tracking-tighter text-red-600 font-['Work_Sans']">
      K-BeriNews
    </div>

    <div class="hidden md:flex gap-6 items-center">
      <a class="font-['Work_Sans'] text-sm font-semibold tracking-tight uppercase text-black border-b-2 border-red-600 pb-1" href="#">Ekonomi</a>
      <a class="font-['Work_Sans'] text-sm font-semibold tracking-tight uppercase text-black  hover:text-red-600 transition-colors" href="#">Politik</a>
      <a class="font-['Work_Sans'] text-sm font-semibold tracking-tight uppercase text-black  hover:text-red-600 transition-colors" href="#">Hukum</a>
      <a class="font-['Work_Sans'] text-sm font-semibold tracking-tight uppercase text-black  hover:text-red-600 transition-colors" href="#">Hiburan</a>
      <a class="font-['Work_Sans'] text-sm font-semibold tracking-tight uppercase text-black  hover:text-red-600 transition-colors" href="#">Teknologi</a>
      <a class="font-['Work_Sans'] text-sm font-semibold tracking-tight uppercase text-black  hover:text-red-600 transition-colors" href="#">Video</a>
    </div>

    <div class="flex items-center gap-4">
      <button class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-slate-50 rounded-full transition-all">
        search
      </button>
      <button onclick="window.location='{{ route('login') }}'"
              class="px-4 py-2 border border-primary text-primary text-sm font-bold rounded-sm hover:bg-slate-50 transition-all">
          Masuk
      </button>
    </div>
  </div>
</nav>