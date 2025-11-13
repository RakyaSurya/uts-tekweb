<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Detail Barang</h2></x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">
                <div class="flex space-x-6">
                    <div class="w-1/3">
                        @if($barang->gambar)
                            <img src="{{ asset('storage/'.$barang->gambar) }}" alt="gambar" class="w-full object-cover rounded">
                        @else
                            <div class="h-48 bg-gray-100 flex items-center justify-center rounded">No image</div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold">{{ $barang->nama }} <span class="text-sm text-gray-500">({{ $barang->kode }})</span></h3>
                        <p class="mt-2 text-gray-700">{{ $barang->deskripsi }}</p>

                        <div class="mt-4 grid grid-cols-3 gap-4">
                            <div><strong>Stok</strong><div>{{ $barang->stok }}</div></div>
                            <div><strong>Harga</strong><div>{{ $barang->harga ? number_format($barang->harga,2) : '-' }}</div></div>
                            <div><strong>Dibuat</strong><div>{{ $barang->created_at->format('d M Y') }}</div></div>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('barangs.index') }}" class="px-4 py-2 bg-gray-200 rounded">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
