<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::latest()->get();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = ['Elektronik', 'Alat Tulis', 'Perabot', 'Pakaian', 'Lainnya'];
        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang'     => 'required|string|unique:barang,kode_barang',
            'nama_barang'     => 'required|string',
            'kategori_barang' => 'required|in:Elektronik,Alat Tulis,Perabot,Pakaian,Lainnya',
            'status'          => 'required|in:Aktif,Tidak Aktif',
        ]);

        Barang::create($validated);

        return redirect('/barang')->with('success', 'Data berhasil ditambahkan');
    }
}