<x-app-layout>
    <div class="flex">

        {{-- SIDEBAR --}}
        @include('admin.sidebar')

        {{-- MAIN --}}
        <main class="ml-64 pt-24 px-gutter pb-section-gap max-w-container-max mx-auto w-full">

            {{-- TOP NAV --}}
            @include('admin.navbar')

            {{-- DASHBOARD CONTENT --}}
            <div class="grid grid-cols-12 gap-6 mt-6">

                {{-- CARD TOTAL BERITA --}}
                <div class="col-span-4 bg-white p-6 rounded-xl shadow-sm border">
                    <h3 class="text-sm text-gray-500">Total Berita</h3>
                    <p class="text-3xl font-bold mt-2">
                        {{ \App\Models\Artikel::count() }}
                    </p>
                </div>

                {{-- CARD PUBLISHED --}}
                <div class="col-span-4 bg-white p-6 rounded-xl shadow-sm border">
                    <h3 class="text-sm text-gray-500">Published</h3>
                    <p class="text-3xl font-bold mt-2 text-green-600">
                        {{ \App\Models\Artikel::where('status','published')->count() }}
                    </p>
                </div>

                {{-- CARD DRAFT --}}
                <div class="col-span-4 bg-white p-6 rounded-xl shadow-sm border">
                    <h3 class="text-sm text-gray-500">Draft</h3>
                    <p class="text-3xl font-bold mt-2 text-yellow-600">
                        {{ \App\Models\Artikel::where('status','draft')->count() }}
                    </p>
                </div>

                {{-- LIST BERITA TERBARU --}}
                <div class="col-span-8 bg-white p-6 rounded-xl shadow-sm border mt-4">
                    <h3 class="font-semibold mb-4">Berita Terbaru</h3>

                    <div class="space-y-3">
                        @foreach(\App\Models\Artikel::latest()->take(5)->get() as $item)
                            <div class="flex justify-between border-b pb-2">

                                <div>
                                    {{-- JUDUL (HOVER + LINK EDIT) --}}
                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                    class="font-medium text-gray-800 hover:text-blue-600 transition">
                                        {{ trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($item->judul)))) }}
                                    </a>

                                    <p class="text-xs text-gray-500">
                                        {{ $item->kategori->nama ?? '-' }}
                                    </p>
                                </div>

                                {{-- STATUS --}}
                                <span class="text-xs px-2 py-1 rounded
                                    {{ $item->status == 'published'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst($item->status) }}
                                </span>

                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- QUICK ACTION --}}
                <div class="col-span-4 bg-white p-6 rounded-xl shadow-sm border mt-4">
                    <h3 class="font-semibold mb-4">Quick Action</h3>

                    <a href="{{ route('admin.tulisberita.index') }}"
                       class="block text-center bg-blue-600 text-white py-2 rounded mb-3">
                        + Tulis Berita
                    </a>

                    <a href="{{ route('admin.news.index') }}"
                       class="block text-center bg-gray-100 py-2 rounded">
                        Kelola Berita
                    </a>
                </div>

            </div>

        </main>
    </div>
</x-app-layout>