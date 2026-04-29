<x-app-layout>

<div class="flex min-h-screen bg-background">

    @include('admin.sidebar')

    <div class="flex-1 ml-64 flex flex-col">

        @include('admin.navbar')

        <main class="p-gutter bg-background min-h-screen">

            <div class="max-w-[1400px] mx-auto grid grid-cols-12 gap-y-gutter">

                <!-- FORM -->
                <form id="form-berita"
                      action="{{ route('admin.tulisberita.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="col-span-12 grid grid-cols-12 gap-y-gutter">

                    @csrf

                    <!-- LEFT -->
                    <div class="col-span-8 flex flex-col gap-stack-lg pr-2">

                        <section class="bg-white p-8 rounded-lg shadow-sm border">

                            <header class="mb-6 border-b pb-4">
                                <h1 class="text-xl font-bold text-primary">Editor Berita Baru</h1>
                                <p class="text-sm text-gray-500">Pastikan data sebelum publish</p>
                            </header>

                            <!-- NAMA + TANGGAL -->
                            <div class="grid grid-cols-2 gap-4 mb-6">

                                <!-- NAMA WARTAWAN (AUTO LOGIN) -->
                                <div>
                                    <label class="text-sm">Nama Wartawan</label>

                                    <input type="text"
                                           class="w-full border px-4 py-3 rounded bg-gray-100"
                                           value="{{ auth()->user()->name }}"
                                           readonly>

                                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                </div>

                                <div>
                                    <label class="text-sm">Tanggal</label>
                                    <input type="date" name="tanggal"
                                        value="{{ date('Y-m-d') }}"
                                        class="w-full border px-4 py-3 rounded">
                                </div>

                            </div>

                            <!-- JUDUL -->
                            <div class="mb-6">
                                <label class="text-sm">Judul *</label>

                                <input id="judul" type="hidden" name="judul" value="{{ old('judul') }}">

                                <trix-editor input="judul"
                                    class="trix-content w-full min-h-[80px] border px-4 py-3 rounded">
                                </trix-editor>
                            </div>

                            <!-- ISI -->
                            <div>
                                <label class="text-sm">Isi *</label>

                                <input id="isi" type="hidden" name="isi" value="{{ old('isi') }}">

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
                                Publish
                            </button>

                        </div>

                        <!-- KATEGORI -->
                        <div class="bg-white p-6 rounded-lg shadow-sm border">

                            <h3 class="font-semibold mb-4">Kategori</h3>

                            <div class="grid grid-cols-2 gap-2">
                                @foreach($kategori ?? [] as $kat)
                                    <label class="flex items-center gap-2 mb-2">
                                        <input type="radio"
                                            name="kategori_id"
                                            value="{{ $kat->id }}">
                                        <span>{{ $kat->nama }}</span>
                                    </label>
                                @endforeach
                            </div>

                        </div>

                        <!-- TAG -->
                        <div class="bg-white p-6 rounded-lg shadow-sm border">
                            {{-- HEADER --}}
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-semibold">Tag</h3>
                                <input type="text"
                                    id="searchTag"
                                    placeholder="Cari tag..."
                                    class="border rounded-lg px-3 py-1.5 text-sm w-48 focus:outline-none focus:ring">
                            </div>
                            {{-- LIST TAG --}}
                            <div class="grid grid-cols-2 gap-2 text-sm max-h-48 overflow-y-auto" id="tagList">
                                @foreach($tag ?? [] as $t)
                                    <label class="flex items-center gap-2 tag-item">
                                        <input type="checkbox" name="tag[]" value="{{ $t->id }}">
                                        <span class="tag-name">{{ $t->nama }}</span>
                                    </label>
                                @endforeach
                            </div>

                        </div>

                        <!-- GAMBAR MULTIPLE -->
                        <input type="file"
                            id="imageInput"
                            name="gambar[]"
                            multiple
                            accept="image/*"
                            class="w-full border rounded">

                        <div id="previewContainer" class="grid grid-cols-3 gap-3"></div>

                        {{-- MODAL ZOOM --}}
                        <div id="imageModal"
                            class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50">

                            <img id="modalImage" class="max-w-4xl max-h-[90vh] rounded shadow">
                        </div>

                    </aside>

                </form>

            </div>

        </main>

    </div>

</div>

</x-app-layout>