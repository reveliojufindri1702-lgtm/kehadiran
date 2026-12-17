@extends('layouts.app')
@section('title', 'Absensi Siswa')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Pencatatan</p>
        <h1 class="page-title">Absensi Siswa</h1>
        <p class="page-sub">Pilih kelas dan tanggal, lalu tandai kehadiran setiap siswa.</p>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="card">
    <h2 class="card-title">Formulir Kehadiran</h2>

    <form method="GET" action="{{ route('absensi.index') }}" id="filterAbsensi" class="form-grid">
        <div class="field">
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="input" data-autosubmit>
                <option value="">Pilih kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected((string) $kelasId === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" class="input" value="{{ $tanggal }}" data-autosubmit>
        </div>
    </form>

    <form method="POST" action="{{ route('absensi.store') }}">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>NIS</th><th>Nama Siswa</th><th>Status Kehadiran</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarSiswa as $s)
                        @php $dipilih = old("status.{$s->id}", $statusTersimpan[$s->id] ?? 'hadir'); @endphp
                        <tr>
                            <td>{{ $s->nis }}</td>
                            <td class="strong">{{ $s->nama }}</td>
                            <td>
                                <div class="radio-group">
                                    @foreach (\App\Models\Absensi::STATUS as $nilai => $label)
                                        <label class="radio radio-{{ $nilai }}">
                                            <input type="radio" name="status[{{ $s->id }}]" value="{{ $nilai }}" @checked($dipilih === $nilai)>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty">
                            {{ $kelasId ? 'Kelas ini belum memiliki siswa.' : 'Pilih kelas yang memiliki siswa.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="form-foot">
            <button type="submit" class="btn btn-success" @disabled($daftarSiswa->isEmpty())>
                <x-icon name="save" /> Simpan Absensi
            </button>
        </div>
    </form>
</div>

<div class="card">
    <h2 class="card-title">Riwayat Pencatatan</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Tanggal</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $a)
                    <tr>
                        <td>{{ $a->tanggal->translatedFormat('j M Y') }}</td>
                        <td>{{ $a->siswa->nis }}</td>
                        <td class="strong">{{ $a->siswa->nama }}</td>
                        <td>{{ $a->siswa->kelas->nama }}</td>
                        <td><span class="badge badge-{{ $a->status }}">{{ $a->status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada riwayat pencatatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
