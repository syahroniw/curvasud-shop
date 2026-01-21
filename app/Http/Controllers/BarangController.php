<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Tampilkan semua barang
    public function index()
    {
        $data_barang = Barang::all();
        return view('barang.index', compact('data_barang'));
    }

    // Simpan barang baru
    public function store(Request $request)
    {
        Barang::create($request->all());
        return redirect()->back()->with('success', 'Barang berhasil ditambah!');
    }

    // Update data barang
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        $barang->update($request->all());
        return redirect()->back()->with('success', 'Stok/Harga berhasil diupdate!');
    }

    // Hapus barang
    public function destroy($id)
    {
        $barang = Barang::find($id);
        $barang->delete();
        return redirect()->back()->with('success', 'Barang dihapus!');
    }

    // TAMPILKAN HALAMAN EDIT
    public function edit($id)
    {
        $barang = Barang::find($id);
        return view('barang.edit', compact('barang'));
    }
}