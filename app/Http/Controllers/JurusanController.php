<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::orderBy('nama')->get();
        return view('jurusan.index', compact('jurusans'));
    }

    // Tambahkan method create ini untuk menampilkan form
    public function create()
    {
        return view('jurusan.create');
    }

    // Tambahkan method store ini untuk menyimpan data form
   public function store(Request $request)
{
    $request->validate([
        'kode' => 'required|string|max:5|unique:jurusans,kode',
        'nama' => 'required|string|max:100',
    ]);

    Jurusan::create([
        'kode' => $request->kode,
        'nama' => $request->nama,
    ]);

    return redirect()->route('jurusan.index')
        ->with('success', 'Data jurusan berhasil ditambahkan.');
}

    public function show($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.show', compact('jurusan'));
    }
}