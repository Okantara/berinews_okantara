<aside class="w-64 fixed top-20 bg-slate-50 border-r px-4 z-60 overflow-y-auto h-full">

<h2 class="text-xl font-bold text-[#003399]">
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'text-[#003399]' : 'text-slate-600' }}">
        K-BeriNews
    </a>
</h2>

    <p class="text-xs text-slate-500 mb-4">
        Admin Panel
    </p>

    <nav class="flex flex-col gap-2">
        <a href="{{ route('admin.tulisberita.index') }}"
           class="px-3 py-2 rounded ">
            Tulis Berita
        </a>

        <a href="{{ route('admin.news.index') }}"
           class="px-3 py-2 rounded 
           {{ request()->routeIs('admin.news') ? 'bg-[#003399] text-white' : 'hover:bg-slate-200' }}">
            Daftar Berita
        </a>

        <a href="{{ route('admin.kategori.index') }}"
           class="px-3 py-2 rounded 
           {{ request()->routeIs('admin.news') ? 'bg-[#003399] text-white' : 'hover:bg-slate-200' }}">
            Kategori
        </a>

        <a href="{{ route('admin.tag.index') }}"
           class="px-3 py-2 rounded 
           {{ request()->routeIs('admin.news') ? 'bg-[#003399] text-white' : 'hover:bg-slate-200' }}">
            Tag
        </a>

        <a href="#"
           class="px-3 py-2 rounded 
           {{ request()->routeIs('admin.news') ? 'bg-[#003399] text-white' : 'hover:bg-slate-200' }}">
            Iklan
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="px-3 py-2 rounded
                hover:bg-slate-200">
                {{ __('Log Out') }}
            </button>
        </form>

    </nav>

    <!-- <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-6">
        @csrf
        <button class="text-red-500">
            Logout
        </button>
    </form> -->

</aside>