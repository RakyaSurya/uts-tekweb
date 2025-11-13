<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Barang</h2></x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('barangs.update',$barang) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 shadow rounded">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium">Kode</label>
                    <input name="kode" value="{{ old('kode',$barang->kode) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Nama</label>
                    <input name="nama" value="{{ old('nama',$barang->nama) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Deskripsi</label>
                    <textarea name="deskripsi" class="mt-1 block w-full border rounded px-3 py-2">{{ old('deskripsi',$barang->deskripsi) }}</textarea>
                </div>

                <div class="mb-4 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok',$barang->stok) }}" class="mt-1 block w-full border rounded px-3 py-2" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Harga</label>
                        <input type="number" step="0.01" name="harga" value="{{ old('harga',$barang->harga) }}" class="mt-1 block w-full border rounded px-3 py-2" />
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Gambar (kosongkan jika tidak diubah)</label>
                    <input type="file" name="gambar" class="mt-1 block w-full" />
                    @if($barang->gambar)
                        <img src="{{ asset('storage/'.$barang->gambar) }}" class="mt-2 max-h-32" alt="gambar">
                    @endif
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ route('barangs.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
