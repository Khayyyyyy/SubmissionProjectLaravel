<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    {{-- Menampilkan pesan sukses jika data berhasil disimpan --}}
    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    {{-- Tombol menuju form tambah data --}}
    <p>
        <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jurusans as $j)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $j->kode }}</td> <!-- Diubah dari $j->code menjadi $j->kode -->
                <td>{{ $j->nama }}</td>
                <td>{{ $j->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    {{-- Link menuju halaman detail (Soal Latihan Singkat No. 2) --}}
                    <a href="{{ url('/jurusan/' . $j->id) }}">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada data jurusan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>