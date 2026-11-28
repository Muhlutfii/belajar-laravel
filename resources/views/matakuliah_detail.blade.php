<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mata Kuliah - {{ $matkul['nama'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        p { font-size: 14px; line-height: 1.6; }
        .btn-back { display: inline-block; margin-top: 15px; padding: 8px 14px; background: #7f8c8d; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>{{ $matkul['kode'] }} - {{ $matkul['nama'] }}</h2>
    <p><b>Jumlah SKS:</b> {{ $matkul['sks'] }} SKS</p>
    <p><b>Semester:</b> {{ $matkul['semester'] }}</p>
    <p><b>Kategori:</b> {{ $matkul['kategori'] }}</p>
    <p><b>Dosen Pengampu:</b> {{ $matkul['dosen'] }}</p>
    <p><b>Deskripsi:</b><br>{{ $matkul['deskripsi'] }}</p>

    <a href="{{ url('/matakuliah') }}" class="btn-back">&larr; Kembali ke Daftar Mata Kuliah</a>
</div>
</body>
</html>