<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SIAM Kehadiran Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $menu = [
        ['dashboard',          'Dashboard',     'layout-dashboard', 'dashboard'],
        ['siswa.index',        'Data Siswa',    'users',            'siswa*'],
        ['kelas.index',        'Data Kelas',    'building-2',       'kelas*'],
        ['absensi.index',      'Absensi Siswa', 'clipboard-check',  'absensi*'],
        ['rekapitulasi.index', 'Rekapitulasi',  'chart-column',     'rekapitulasi*'],
        ['laporan.index',      'Laporan',       'file-chart-column','laporan*'],
        ['pengaturan',         'Pengaturan',    'settings-2',       'pengaturan*'],
    ];
@endphp

<div class="app-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('welcome') }}" class="brand">
            <span class="brand-mark"><x-icon name="graduation-cap" /></span>
            <span class="brand-text">
                <strong>SISTEM INFORMASI<br>KEHADIRAN SISWA</strong>
                <small>Administrasi Sekolah</small>
            </span>
        </a>

        <div class="nav-label">Menu Utama</div>
        <nav class="nav">
            @foreach ($menu as [$rute, $label, $ikon, $pola])
                <a href="{{ route($rute) }}" class="nav-item {{ request()->is($pola) ? 'active' : '' }}">
                    <x-icon :name="$ikon" />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-foot">
            <span>Sistem Administrasi Kehadiran</span>
            <span>© {{ date('Y') }} Sekolah Indonesia</span>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" data-sidebar-open aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>
                <span class="topbar-title">@yield('title')</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date">{{ now()->translatedFormat('l, j F Y') }}</span>
                <span class="user-chip">
                    <span class="avatar">AS</span>
                    <span class="user-name">Admin Sekolah</span>
                </span>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success" data-autohide>{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
