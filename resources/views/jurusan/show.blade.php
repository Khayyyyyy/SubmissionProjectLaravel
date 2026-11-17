<h1>Detail Jurusan</h1>
<p><strong>Kode:</strong> {{ $jurusan->kode }}</p>
<p><strong>Nama Jurusan:</strong> {{ $jurusan->nama }}</p>
<p><strong>Waktu Pembuatan:</strong> {{ $jurusan->created_at->format('d-m-Y H:i:s') }}</p>

<a href="{{ url('/jurusan') }}">← Kembali ke Daftar Jurusan</a>