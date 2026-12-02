<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        .aktif { color: green; font-weight: bold; }
        .tidak-aktif { color: red; font-weight: bold; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Data Barang</h2>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="/barang/create">+ Tambah Barang</a><br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barang as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori_barang }}</td>
                    <td>
                        @if ($item->status == 'Aktif')
                            <span class="aktif">Aktif</span>
                        @else
                            <span class="tidak-aktif">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>