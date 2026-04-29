<x-app-layout>

<div class="flex">

    @include('admin.sidebar')

    <div class="flex-1 ml-64 bg-white min-h-screen">

        @include('admin.navbar')

        <main class="pt-20 px-6 pb-10">

            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Kelola Tag Berita
                    </h1>
                </div>

            </div>

            {{-- FORM TAMBAH --}}
            <div class="bg-white border p-4 rounded-lg mb-6">

                <form action="{{ route('admin.tag.store') }}" method="POST" class="flex gap-3">
                    @csrf

                    <input type="text"
                           name="nama"
                           placeholder="Nama tag"
                           class="w-full border rounded px-3 py-2"
                           required>

                    <button class="bg-blue-500 text-white px-4 py-2 rounded">
                        Tambah
                    </button>

                </form>

            </div>

            {{-- TABLE --}}
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">

                <table class="w-full text-left">

                    <thead class="bg-gray-100 border-b text-center">
                        <tr>
                            <th class="p-4">Tag</th>
                            <th class="p-4">Slug</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($tag as $item)
                        <tr class="border-b text-center">

                            <td class="p-4">{{ $item->nama }}</td>
                            <td class="p-4">{{ $item->slug }}</td>

                            <td class="p-4 flex justify-center gap-2">

                                {{-- EDIT --}}
                                <button
                                    onclick='openEditModal(@json($item))'
                                    class="text-blue-600 hover:underline">
                                    Edit
                                </button>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.tag.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus tag ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>

                            </td>

                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </main>
    </div>
</div>


{{-- MODAL EDIT --}}
<div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">

    <div class="bg-white p-6 rounded w-96">

        <h2 class="text-lg font-bold mb-3">Edit Tag</h2>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <input type="text"
                   name="nama"
                   id="editNama"
                   class="w-full border px-3 py-2 mb-3"
                   required>

            <div class="flex justify-end gap-2">

                <button type="button"
                        onclick="closeModal()"
                        class="px-3 py-2 bg-gray-300 rounded">
                    Batal
                </button>

                <button class="px-3 py-2 bg-blue-500 text-white rounded">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function openEditModal(item) {
        document.getElementById('editModal').classList.remove('hidden');

        document.getElementById('editNama').value = item.nama;

        document.getElementById('editForm').action = `/admin/tag/${item.id}`;
    }

    function closeModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>

</x-app-layout>