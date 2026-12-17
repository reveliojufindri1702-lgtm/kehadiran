@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Informasi Aplikasi</p>
        <h1 class="page-title">Pengaturan</h1>
        <p class="page-sub">Identitas contoh untuk tampilan prototipe sekolah.</p>
    </div>
</div>

<div class="grid-3-2">
    <div class="card">
        <h2 class="card-title">Profil Pengelola</h2>
        <div class="profile">
            <span class="avatar avatar-lg">AS</span>
            <div>
                <strong>Admin Sekolah</strong>
                <p class="muted-sm">Pengelola data kehadiran</p>
            </div>
        </div>
        <dl class="kv">
            <div><dt>Peran</dt><dd class="strong">Administrator (contoh)</dd></div>
            <div><dt>Pengaturan akun</dt><dd>Kelola akses melalui sistem sekolah yang aman.</dd></div>
        </dl>
    </div>

    <div class="card">
        <h2 class="card-title">Identitas Sekolah</h2>
        <dl class="kv">
            <div><dt>Nama sekolah</dt><dd class="strong">SMP Nusantara</dd></div>
            <div><dt>Lokasi</dt><dd>Bandung, Jawa Barat</dd></div>
            <div><dt>Tahun ajaran</dt><dd>2025/2026</dd></div>
        </dl>
    </div>
</div>

<div class="info-banner">
    Ini adalah prototipe tanpa autentikasi. Jangan masukkan data siswa sungguhan sebelum aplikasi diintegrasikan dengan sistem akses sekolah yang aman.
</div>

<a href="{{ route('welcome') }}" class="btn btn-soft"><x-icon name="log-out" /> Keluar ke Halaman Pembuka</a>
@endsection
