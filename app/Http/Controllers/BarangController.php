<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // ambil keyword pencarian
        $q = $request->q;
    
        // ambil data barang dari database
        $barangs = Barang::when($q, function ($query) use ($q) {
            $query->where('nama', 'like', "%$q%")
                  ->orWhere('kode', 'like', "%$q%");
        })->paginate(10);
    
        // kirim data ke view
        return view('barangs.index', compact('barangs', 'q'));
    }
    

    public function create()
    {
        return view('barangs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:barangs,kode',
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'stok' => 'required|integer|min:0',
            'harga' => 'nullable|numeric',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('barangs','public');
        }

        Barang::create($data);
        return redirect()->route('barangs.index')->with('success','Barang ditambahkan.');
    }

    public function show(Barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barangs.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'kode' => 'required|unique:barangs,kode,'.$barang->id,
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'stok' => 'required|integer|min:0',
            'harga' => 'nullable|numeric',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('barangs','public');
        }

        $barang->update($data);
        return redirect()->route('barangs.index')->with('success','Barang diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();

        return redirect()->route('barangs.index')->with('success','Barang dihapus.');
    }
}
