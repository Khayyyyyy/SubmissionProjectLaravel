<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Berita</title>
</head>
<body>
    <h2>Data Berita</h2>
    <a href="/berita/create">+ Tambah Berita</a>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Kategori Berita</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($berita as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->judul_berita }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->isi_berita, 100) }}</td>
                    <td>{{ $item->kategori_berita }}</td>
                    <td>{{ $item->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>