<x-app-layout>

<div class="flex min-h-screen bg-background">

    @include('admin.sidebar')

    <div class="flex-1 ml-64 flex flex-col">

        @include('admin.navbar')

        <main class="p-gutter bg-background min-h-screen">

            <div class="max-w-[1400px] mx-auto grid grid-cols-12 gap-y-gutter">

                <!-- FORM -->
                <form id="form-berita"
                      action="{{ route('admin.news.update', $artikel->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="col-span-12 grid grid-cols-12 gap-y-gutter">

                    @csrf
                    @method('PUT')

                    <!-- LEFT -->
                    <div class="col-span-8 flex flex-col gap-stack-lg pr-2">

                        <section class="bg-white p-8 rounded-lg shadow-sm border">

                            <header class="mb-6 border-b pb-4">
                                <h1 class="text-xl font-bold text-primary">Edit Berita</h1>
                                <p class="text-sm text-gray-500">Ubah data berita yang sudah ada</p>
                            </header>

                            <!-- JUDUL -->
                            <div class="mb-6">
                                <label class="text-sm">Judul *</label>

                                <input id="judul" type="hidden" name="judul"
                                    value="{{ old('judul', $artikel->judul) }}">

                                <trix-editor input="judul"
                                    class="trix-content w-full min-h-[80px] border px-4 py-3 rounded">
                                </trix-editor>
                            </div>

                            <!-- ISI (TRIX STYLE) -->
                            <div>
                                <label class="text-sm">Isi *</label>

                                <input id="isi" type="hidden" name="isi"
                                    value="{{ old('isi', $artikel->isi) }}">

                                <trix-editor input="isi"
                                    class="trix-content w-full min-h-[400px] border px-4 py-3 rounded">
                                </trix-editor>
                            </div>

                        </section>

                    </div>

                    <!-- RIGHT -->
                    <aside class="col-span-4 flex flex-col gap-6 pl-4">

                        <!-- PUBLISH -->
                        <div class="bg-white p-6 rounded-lg shadow-sm border">

                            <h3 class="font-semibold mb-4">Publikasi</h3>

                            <button type="submit" name="status" value="draft"
                                class="w-full py-3 border rounded mb-3">
                                Simpan Draft
                            </button>

                            <button type="submit" name="status" value="published"
                                class="w-full py-3 bg-blue-600 text-white rounded">
                                Update & Publish
                            </button>

                            <div class="mt-3 text-sm text-gray-500">
                                Status: <b>{{ ucfirst($artikel->status) }}</b>
                            </div>

                        </div>

                        <!-- KATEGORI -->
                        <div class="bg-white p-6 rounded-lg shadow-sm border">

                            <h3 class="font-semibold mb-4">Kategori</h3>

                            <div class="grid grid-cols-2 gap-2">
                                @foreach($kategori ?? [] as $kat)
                                    <label class="flex items-center gap-2 mb-2">
                                        <input type="radio"
                                            name="kategori_id"
                                            value="{{ $kat->id }}"
                                            @if(old('kategori_id', $artikel->kategori_id) == $kat->id) checked @endif>
                                        <span>{{ $kat->nama }}</span>
                                    </label>
                                @endforeach
                            </div>

                        </div>

                        <!-- TAG -->
                        <div class="bg-white p-6 rounded-lg shadow-sm border">

                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-semibold">Tag</h3>
                                <input type="text"
                                    id="searchTag"
                                    placeholder="Cari tag..."
                                    class="border rounded-lg px-3 py-1.5 text-sm w-48">
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-sm max-h-48 overflow-y-auto" id="tagList">
                                @foreach($tag ?? [] as $t)
                                    <label class="flex items-center gap-2 tag-item">
                                        <input type="checkbox"
                                            name="tag[]"
                                            value="{{ $t->id }}"
                                            @if(in_array($t->id, old('tag', $artikel->tag->pluck('id')->toArray()))) checked @endif>
                                        <span class="tag-name">{{ $t->nama }}</span>
                                    </label>
                                @endforeach
                            </div>

                        </div>

                        <!-- GAMBAR (SINGLE EDIT VERSION) -->
                        <div class="bg-white p-6 rounded-lg shadow-sm border">

                            <h3 class="font-semibold mb-4">Gambar Utama</h3>

                            @if($artikel->gambar && count($artikel->gambar) > 0)
                                <img src="{{ asset('storage/' . $artikel->gambar[0]) }}"
                                    class="w-full h-40 object-cover rounded mb-3">
                            @endif

                            <input type="file"
                                name="gambar"
                                accept="image/*"
                                class="w-full border rounded">

                        </div>

                    </aside>

                </form>

            </div>

        </main>

    </div>

</div>

</x-app-layout>