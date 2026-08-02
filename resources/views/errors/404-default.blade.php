<!DOCTYPE html>
<html>
<head>
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: #f4f4f4;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 5px;
            display: inline-block;
        }
        h1 { color: #e74c3c; font-size: 48px; margin: 0; }
        p { color: #555; font-size: 18px; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Halaman Tidak Ditemukan</h2>
        <p>Maaf, halaman yang Anda cari tidak tersedia.</p>
        <p>
            <a href="{{ url('/') }}">
                <i class="fas fa-home"></i> Klik di sini untuk kembali ke Beranda
            </a>
        </p>
    </div>
</body>
</html>