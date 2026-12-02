<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->get();
        return view('berita.index', compact('berita'));
    }

    public function create()
    {
        $kategoriList = ['Politik', 'Ekonomi', 'Olahraga', 'Teknologi', 'Pendidikan'];
        return view('berita.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_berita'    => 'required',
            'isi_berita'      => 'required',
            'kategori_berita' => 'required',
        ]);

        Berita::create($validated);

        return redirect('/berita')->with('success', 'Data berhasil ditambahkan');
    }
}