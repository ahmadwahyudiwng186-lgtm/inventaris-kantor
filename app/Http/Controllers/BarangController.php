<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // tampil data
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    // form tambah
    public function create()
    {
        return view('barang.create');
    }

    // simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|numeric',
            'kondisi' => 'required'
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success','Data berhasil ditambahkan');
    }

    // form edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|numeric',
            'kondisi' => 'required'
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success','Data berhasil diupdate');
    }

    // hapus data
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success','Data berhasil dihapus');
    }
}
