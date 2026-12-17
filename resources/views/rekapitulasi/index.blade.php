@extends('layouts.app')
@section('title', 'Rekapitulasi')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Analisis Data</p>
        <h1 class="page-title">Rekapitulasi Kehadiran</h1>
        <p class="page-sub">Ringkasan absensi berdasarkan periode.</p>
    </div>
    <div class="segmented">
        @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $kode => $label)
            <a href="{{ route('rekapitulasi.index', ['periode' => $kode]) }}" class="{{ $periode === $kode ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="info-banner">
    Periode {{ $namaPeriode }} · {{ $mulai->translatedFormat('j M Y') }} – {{ $akhir->translatedFormat('j M Y') }}
</div>

<div class="stat-grid stat-grid-4">
    @php
        $kartu = [
            ['Total Hadir', $ringkasan['hadir'], 'circle-check', 'green'],
            ['Total Izin', $ringkasan['izin'], 'file-check', 'indigo'],
            ['Total Sakit', $ringkasan['sakit'], 'heart-pulse', 'orange'],
            ['Total Alpa', $ringkasan['alpa'], 'user-round-x', 'red'],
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

<div class="grid-1-2">
    <div class="card">
        <div class="card-head"><h2>Persentase Kehadiran</h2></div>
        <div class="chart-box chart-box-donut chart-center">
            <canvas id="chartPersen"></canvas>
            <div class="donut-center"><strong>{{ $persenHadir }}%</strong><span>hadir</span></div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h2>Ringkasan Per Kelas</h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Kelas</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpa</th><th>% Hadir</th></tr>
                </thead>
                <tbody>
                    @forelse ($perKelas as $baris)
                        <tr>
                            <td class="strong">{{ $baris['nama'] }}</td>
                            <td>{{ $baris['hadir'] }}</td>
                            <td>{{ $baris['izin'] }}</td>
                            <td>{{ $baris['sakit'] }}</td>
                            <td>{{ $baris['alpa'] }}</td>
                            <td>{{ $baris['persen'] }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada data kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
    SIAM.donutChart('chartPersen', @json(array_values($ringkasan)), true);
</script>
@endpush
