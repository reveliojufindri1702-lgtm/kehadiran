@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Ikhtisar Sekolah</p>
        <h1 class="page-title">Selamat datang 👋</h1>
        <p class="page-sub">Pantau kehadiran siswa dengan mudah dan teratur.</p>
    </div>
    <a href="{{ route('absensi.index') }}" class="btn btn-primary"><x-icon name="plus" /> Catat Absensi</a>
</div>

<div class="stat-grid stat-grid-5">
    @php
        $kartu = [
            ['Seluruh Siswa', $totalSiswa, 'users', 'blue'],
            ['Hadir Hari Ini', $hadir, 'circle-check', 'green'],
            ['Izin Hari Ini', $izin, 'file-check', 'indigo'],
            ['Sakit Hari Ini', $sakit, 'heart-pulse', 'orange'],
            ['Alpa Hari Ini', $alpa, 'user-round-x', 'red'],
        ];
    @endphp
    @foreach ($kartu as [$judul, $nilai, $ikon, $warna])
        <div class="card stat-card">
            <span class="stat-icon tone-{{ $warna }}"><x-icon :name="$ikon" /></span>
            <p class="stat-label">{{ $judul }}</p>
            <p class="stat-value">{{ $nilai }}</p>
        </div>
    @endforeach
</div>

<div class="grid-2-1">
    <div class="card">
        <div class="card-head">
            <h2>Statistik Kehadiran</h2>
            <span class="muted-sm">7 hari terakhir</span>
        </div>
        <div class="chart-box"><canvas id="chartStatistik"></canvas></div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Komposisi Kehadiran</h2>
            <span class="muted-sm">Semua catatan</span>
        </div>
        <div class="chart-box chart-box-donut"><canvas id="chartKomposisi"></canvas></div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Aktivitas Absensi Terbaru</h2>
        <a href="{{ route('laporan.index') }}" class="btn btn-soft btn-sm">Lihat semua <x-icon name="arrow-right" /></a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Siswa</th><th>Kelas</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $a)
                    <tr>
                        <td class="strong">{{ $a->siswa->nama }}</td>
                        <td>{{ $a->siswa->kelas->nama }}</td>
                        <td>{{ $a->tanggal->translatedFormat('j M Y') }}</td>
                        <td><span class="badge badge-{{ $a->status }}">{{ $a->status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada catatan absensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
    SIAM.barChart('chartStatistik', @json($chartLabel), @json($chartData));
    SIAM.donutChart('chartKomposisi', @json($komposisi), true);
</script>
@endpush
