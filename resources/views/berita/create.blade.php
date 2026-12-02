<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
</head>
<body>
    <h2>Form Input Berita</h2>
    <a href="/berita">Kembali ke Daftar Berita</a>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/berita" method="POST">
        @csrf

        <div>
            <label for="judul_berita">Judul Berita</label><br>
            <input type="text" id="judul_berita" name="judul_berita" value="{{ old('judul_berita') }}">
        </div>

        <div>
            <label for="kategori_berita">Kategori Berita</label><br>
            <select id="kategori_berita" name="kategori_berita">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoriList as $kategori)
                    <option value="{{ $kategori }}" {{ old('kategori_berita') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="isi_berita">Isi Berita</label><br>
            <textarea id="isi_berita" name="isi_berita" rows="5">{{ old('isi_berita') }}</textarea>
        </div>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>