<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
</head>
<body>
    <h2>Tambah Data Barang</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/barang" method="POST">
        @csrf

        <label>Kode Barang</label><br>
        <input type="text" name="kode_barang" value="{{ old('kode_barang') }}"><br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"><br><br>

        <label>Kategori Barang</label><br>
        <select name="kategori_barang">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $k)
                <option value="{{ $k }}" {{ old('kategori_barang') == $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select><br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select><br><br>

        <button type="submit">Simpan</button>
        <a href="/barang">Kembali</a>
    </form>
</body>
</html>