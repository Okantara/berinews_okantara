<x-app-layout>

<div class="flex">

    {{-- SIDEBAR --}}
    @include('admin.sidebar')

    <div class="flex-1 ml-64 bg-white min-h-screen">

        {{-- TOP NAV --}}
        @include('admin.navbar')

        <main class="pt-5 px-6 pb-10 max-w-7xl mx-auto">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">

                <div>
                    <nav class="text-xs text-gray-500 flex items-center gap-2 mb-1">
                        <span>ADMIN</span>
                        <span>›</span>
                        <span class="text-blue-700">DAFTAR BERITA</span>
                    </nav>

                    <h1 class="text-2xl font-bold text-gray-800">
                        Kelola Daftar Berita
                    </h1>

                    <p class="text-gray-500">
                        Pantau, edit, dan publikasikan konten berita harian Anda.
                    </p>
                </div>

                <a href="{{ route('admin.tulisberita.index') }}"
                   class="bg-blue-500 text-white rounded-xl px-6 py-3 flex items-center gap-2 hover:opacity-90 transition">
                    Tambah Berita
                </a>

            </div>

            {{-- FILTER BAR --}}
            <div class="bg-white border p-4 mb-6 flex flex-wrap items-center gap-4">
                <span class="text-xs font-bold uppercase text-gray-500">Filter:</span>
                <form method="GET" action="{{ route('admin.news.index') }}" 
                    class="flex flex-wrap items-center gap-3">
                    {{-- KATEGORI --}}
                    <select name="kategori" class="border px-3 py-1.5 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($artikel->pluck('kategori')->unique('id') as $kat)
                            <option value="{{ $kat->id }}" 
                                {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    {{-- STATUS --}}
                    <select name="status" class="border px-3 py-1.5 text-sm">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>
                            Published
                        </option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                    {{-- BUTTON --}}
                    <button type="submit" 
                            class="bg-blue-600 text-white px-3 py-1.5 text-sm rounded">
                        Filter
                    </button>
                </form>
                {{-- INFO --}}
                <div class="ml-auto text-sm text-gray-500">
                    Menampilkan {{ $artikel->count() }} berita
                </div>
            </div>

            {{-- TABLE --}}
            <div class="bg-white border overflow-hidden">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">Judul Berita</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Penulis</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($artikel as $item)
                        <tr class="border-b hover:bg-gray-50">

                            {{-- JUDUL --}}
                            <td class="p-4">
                                <div class="font-semibold text-sm">
                                    {{ trim(preg_replace('/\s+/', ' ', str_replace('&nbsp;', ' ', strip_tags($item->judul)))) }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    ID-{{ $item->id }}
                                </div>
                            </td>

                            {{-- KATEGORI --}}
                            <td class="p-4">
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">
                                    {{ $item->kategori->nama ?? '-' }}
                                </span>
                            </td>

                            {{-- PENULIS --}}
                            <td class="p-4 text-sm">
                                {{ $item->user->name ?? '-' }}
                            </td>

                            {{-- TANGGAL --}}
                            <td class="p-4 text-sm text-gray-500">
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="p-4">
                                @if($item->status == 'published')
                                    <span class="text-green-600 text-xs font-bold">Published</span>
                                @elseif($item->status == 'draft')
                                    <span class="text-gray-500 text-xs font-bold">Draft</span>
                                @else
                                    <span class="text-yellow-500 text-xs font-bold">{{ $item->status }}</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-2">

                                    <a href="#"
                                       class="text-gray-500 hover:text-blue-600">
                                        View
                                    </a>

                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                       class="text-gray-500 hover:text-blue-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.news.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-gray-500 hover:text-red-600">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Belum ada berita
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-6 flex items-center justify-between text-sm text-gray-500">

                <div>
                    Menampilkan {{ $artikel->count() }} berita
                </div>

                <div class="flex gap-1">
                    {{ $artikel->links() }}
                </div>

            </div>

            {{-- STATS --}}
            <div class="grid md:grid-cols-3 gap-4 mt-8">

                <div class="border-l-4 border-blue-500 p-4 bg-white">
                    <p class="text-xs text-gray-500">Berita Terbit Hari Ini</p>
                    <h3 class="text-2xl font-bold">
                        {{ $artikel->where('status','published')->count() }}
                    </h3>
                </div>

                <div class="border-l-4 border-gray-900 p-4 bg-white">
                    <p class="text-xs text-gray-500">Draft Menunggu Review</p>
                    <h3 class="text-2xl font-bold">
                        {{ $artikel->where('status','draft')->count() }}
                    </h3>
                </div>

                <div class="border-l-4 border-green-500 p-4 bg-white">
                    <p class="text-xs text-gray-500">Total Views</p>
                    <h3 class="text-2xl font-bold">
                        {{ $artikel->sum('views') }}
                    </h3>
                </div>

            </div>

        </main>

    </div>

</div>

</x-app-layout>