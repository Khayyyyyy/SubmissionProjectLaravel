<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jurusan</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Jurusan</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jurusans as $j)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $j->kode }}</td>
                <td>{{ $j->nama }}</td>
                <td>{{ $j->jenjang }}</td>
                <td>{{ $j->akreditasi }}</td>
                <td>{{ $j->keterangan }}</td>
                <td>
                    <a href="{{ route('jurusan.edit', $j->id) }}">Ubah</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Belum ada data jurusan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data jurusan: {{ $jurusans->count() }}</p>
</body>
</html>