<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Jurusan</title>
</head>
<body>
    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="code" value="{{ old('code') }}">
            @error('code') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div style="margin-top: 10px;">
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}">
            @error('nama') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div style="margin-top: 10px;">
            <label>Jenjang</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : '' }}>S3</option>
            </select>
            @error('jenjang') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div style="margin-top: 10px;">
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Akreditasi" {{ old('akreditasi') == 'Akreditasi' ? 'selected' : '' }}>Akreditasi</option>
            </select>
            @error('akreditasi') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div style="margin-top: 10px;">
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4" cols="35">{{ old('keterangan') }}</textarea>
            @error('keterangan') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div style="margin-top: 15px;">
            <button type="submit">Simpan</button>
            <a href="{{ route('jurusan.index') }}">Kembali</a>
        </div>
    </form>
</body>
</html>