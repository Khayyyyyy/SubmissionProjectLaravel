<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Jurusan</label>
            <input type="text" name="kode" value="{{ old('kode', $jurusan->kode) }}">
            @error('kode')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Jurusan</label>
            <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}">
            @error('nama')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenjang</label>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
            </select>
            @error('jenjang')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Akreditasi</label>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Akreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Akreditasi' ? 'selected' : '' }}>Akreditasi</option>
            </select>
            @error('akreditasi')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="4">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
            @error('keterangan')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('jurusan.index') }}">Batal</a>
        </div>
    </form>
</body>
</html>