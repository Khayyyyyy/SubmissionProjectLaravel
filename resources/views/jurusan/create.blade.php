<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>
    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf
        <div>
    <label>Kode Jurusan</label><br>
    <input type="text" name="kode" value="{{ old('kode') }}">
    @error('kode')
        <p style="color:red">{{ $message }}</p>
    @enderror
</div>

        <div style="margin-top: 10px;">
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}">
            @error('nama')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-top: 15px;">
            <button type="submit">Simpan</button>
            <a href="{{ route('jurusan.index') }}">Kembali</a>
        </div>
    </form>
</body>
</html>