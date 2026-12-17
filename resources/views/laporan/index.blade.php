@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="page-head no-print">
    <div>
        <p class="eyebrow">Dokumen Sekolah</p>
        <h1 class="page-title">Laporan Kehadiran</h1>
        <p class="page-sub">Saring catatan lalu cetak atau salin ke Excel.</p>
    </div>
</div>

<div class="print-only print-header">
    <h1>Laporan Kehadiran Siswa</h1>
    <p>SMP Nusantara · Bandung, Jawa Barat</p>
    @if ($filter['dari'] || $filter['sampai'])
        <p>Periode: {{ $filter['dari'] ? \Carbon\Carbon::parse($filter['dari'])->translatedFormat('j M Y') : '…' }}
           – {{ $filter['sampai'] ? \Carbon\Carbon::parse($filter['sampai'])->translatedFormat('j M Y') : '…' }}</p>
    @endif
</div>

<div class="card">
    <form method="GET" action="{{ route('laporan.index') }}" class="filter-grid no-print">
        <div class="field">
            <label for="siswa_id">Nama siswa</label>
            <select id="siswa_id" name="siswa_id" class="input" data-autosubmit>
                <option value="">Semua siswa</option>
                @foreach ($daftarSiswa as $s)
                    <option value="{{ $s->id }}" @selected((string) $filter['siswa_id'] === (string) $s->id)>{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="input" data-autosubmit>
                <option value="">Semua kelas</option>
                @foreach ($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected((string) $filter['kelas_id'] === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="dari">Dari tanggal</label>
            <input type="date" id="dari" name="dari" class="input" value="{{ $filter['dari'] }}" data-autosubmit>
        </div>
        <div class="field">
            <label for="sampai">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" class="input" value="{{ $filter['sampai'] }}" data-autosubmit>
        </div>
    </form>

    <div class="btn-row no-print">
        <button type="button" class="btn btn-primary" data-print><x-icon name="printer" /> Cetak Laporan</button>
        <button type="button" class="btn btn-soft" data-print><x-icon name="file-text" /> Simpan sebagai PDF</button>
        <button type="button" class="btn btn-soft" data-copy-table="tabelLaporan"><x-icon name="copy" /> Salin untuk Excel</button>
    </div>
    <p class="hint no-print">Untuk PDF, pilih “Simpan sebagai PDF” pada dialog cetak. Data Excel disalin sebagai tabel yang dapat ditempel ke lembar kerja.</p>

    <h2 class="card-title section-gap">Daftar Kehadiran Siswa</h2>
    <div class="table-wrap">
        <table class="table" id="tabelLaporan">
            <thead>
                <tr><th>Tanggal</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($laporan as $a)
                    <tr>
                        <td>{{ $a->tanggal->translatedFormat('j M Y') }}</td>
                        <td>{{ $a->siswa->nis }}</td>
                        <td>{{ $a->siswa->nama }}</td>
                        <td>{{ $a->siswa->kelas->nama }}</td>
                        <td>{{ $a->status_label }}</td>
                    </tr>
                @empty
                    <tr data-skip-copy><td colspan="5" class="empty">Tidak ada catatan untuk filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
