<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 500px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        p { line-height: 1.8; margin: 6px 0; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Kartu Profil Mahasiswa</h2>
        <p><b>NIM:</b> {{ $profil['nim'] }}</p>
        <p><b>Nama:</b> {{ $profil['nama'] }}</p>
        <p><b>Program Studi:</b> {{ $profil['prodi'] }}</p>
        <p><b>Semester:</b> {{ $profil['semester'] }}</p>
        <p><b>Kampus:</b> {{ $profil['kampus'] }}</p>
    </div>
</body>
</html>