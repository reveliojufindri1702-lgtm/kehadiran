<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Kehadiran Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="welcome-body">
<div class="welcome">
    <section class="welcome-hero">
        <div class="brand">
            <span class="brand-mark"><x-icon name="graduation-cap" /></span>
            <span class="brand-text"><strong>SISTEM INFORMASI<br>KEHADIRAN SISWA</strong></span>
        </div>

        <div class="hero-copy">
            <p class="eyebrow-teal">Administrasi Sekolah</p>
            <h1>Kehadiran terkelola. Sekolah lebih terarah.</h1>
            <p class="hero-sub">Pantau data siswa, catat absensi, dan susun laporan dalam satu ruang kerja yang rapi.</p>
        </div>

        <p class="hero-foot">© {{ date('Y') }} Sekolah Indonesia</p>
    </section>

    <section class="welcome-panel">
        <div class="welcome-card">
            <span class="welcome-icon"><x-icon name="school" /></span>
            <p class="eyebrow-gray">Selamat datang</p>
            <h2>Mulai dari sini.</h2>
            <p class="welcome-desc">Buka dashboard untuk menjelajahi sistem informasi kehadiran siswa.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-block">
                Masuk ke Dashboard <x-icon name="arrow-right" />
            </a>
            <p class="welcome-note">Mode pratinjau tanpa autentikasi. Jangan gunakan data siswa sungguhan tanpa sistem akses sekolah yang aman.</p>
        </div>
    </section>
</div>
</body>
</html>
