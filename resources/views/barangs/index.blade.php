<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Barang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <!-- Form Pencarian -->
            <div class="flex justify-between mb-4">
                <form method="GET" class="flex items-center space-x-2">
                    <input name="q" type="text" value="{{ $q ?? '' }}" placeholder="Cari nama atau kode..."
                           class="border rounded px-3 py-2" />
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                        Cari
                    </button>
                </form>

                <a href="{{ route('barangs.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded">
                    Tambah Barang
                </a>
            </div>

            <!-- TABEL -->
            <div class="bg-white shadow sm:rounded-lg p-6">
                <table class="min-w-full text-sm">
                    <thead class="border-b font-medium">
                        <tr>
                            <th class="px-6 py-3 text-left">Kode</th>
                            <th class="px-6 py-3 text-left">Nama</th>
                            <th class="px-6 py-3 text-left">Stok</th>
                            <th class="px-6 py-3 text-left">Harga</th>
                            <th class="px-6 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barangs as $barang)
                            <tr class="border-b">
                                <td class="px-6 py-4">{{ $barang->kode }}</td>
                                <td class="px-6 py-4">{{ $barang->nama }}</td>
                                <td class="px-6 py-4">{{ $barang->stok }}</td>
                                <td class="px-6 py-4">{{ number_format($barang->harga) }}</td>

                                <td class="px-6 py-4 space-x-3">
                                    <a href="{{ route('barangs.edit', $barang) }}" class="text-blue-600">Edit</a>

                                    <form action="{{ route('barangs.destroy', $barang) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600"
                                                onclick="return confirm('Yakin hapus?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">
                                    Tidak ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
