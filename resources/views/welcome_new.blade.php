<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jurnal PKL - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hero-content {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .hero-content p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
        }

        .btn-home {
            margin: 0 0.5rem;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
        }

        .features {
            background: white;
            border-radius: 10px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 600px;
        }

        .features h3 {
            margin-bottom: 2rem;
            color: #333;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .feature-item::before {
            content: "✓";
            display: inline-block;
            width: 30px;
            height: 30px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            margin-right: 1rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="hero-content">
        <h1>📔 Jurnal PKL</h1>
        <p>Platform pencatatan jurnal Praktik Kerja Lapangan</p>

        @auth
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-home">Dashboard</a>
            </div>
        @else
            <div>
                <a href="{{ route('login') }}" class="btn btn-light btn-home">Login</a>
            </div>
        @endauth
    </div>

    <div class="features">
        <h3>Fitur Utama</h3>
        <div class="feature-item">Sistem Login & Register Aman</div>
        <div class="feature-item">Pencatatan Jam Kerja Otomatis</div>
        <div class="feature-item">Input Kegiatan & Langkah Kerja</div>
        <div class="feature-item">Pencatatan Alat & Bahan</div>
        <div class="feature-item">Riwayat Jurnal Lengkap</div>
        <div class="feature-item">Akses Data Pribadi Terjamin</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
