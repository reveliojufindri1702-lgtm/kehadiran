@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Master Data</p>
        <h1 class="page-title">Data Siswa</h1>
        <p class="page-sub">Kelola informasi siswa yang terdaftar.</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="modalSiswa" data-mode="tambah">
        <x-icon name="plus" /> Tambah Siswa
    </button>
</div>

<div class="card">
    <div class="field field-search">
        <label for="cariSiswa">Cari siswa</label>
        <input type="search" id="cariSiswa" class="input" placeholder="Cari nama, NIS, atau kelas..." data-table-filter="tabelSiswa" autocomplete="off">
    </div>

    <div class="table-wrap">
        <table class="table" id="tabelSiswa">
            <thead>
                <tr>
                    <th>NIS</th><th>Nama Siswa</th><th>Jenis Kelamin</th><th>Kelas</th><th>Alamat</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($siswa as $s)
                    <tr>
                        <td>{{ $s->nis }}</td>
                        <td class="strong">{{ $s->nama }} @if ($s->is_demo)<span class="badge badge-demo">Demo</span>@endif</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->kelas->nama }}</td>
                        <td>{{ $s->alamat }}</td>
                        <td>
                            @if ($s->is_demo)
                                <span class="muted">—</span>
                            @else
                                <div class="row-actions">
                                    <button type="button" class="icon-btn" title="Ubah"
                                        data-modal-open="modalSiswa" data-mode="edit"
                                        data-record="{{ json_encode(['id' => $s->id, 'nis' => $s->nis, 'nama' => $s->nama, 'jenis_kelamin' => $s->jenis_kelamin, 'kelas_id' => $s->kelas_id, 'alamat' => $s->alamat]) }}">
                                        <x-icon name="pencil" />
                                    </button>
                                    <form method="POST" action="{{ route('siswa.destroy', $s) }}" data-confirm="Hapus data siswa {{ $s->nama }}?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Hapus"><x-icon name="trash-2" /></button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada data siswa.</td></tr>
                @endforelse
                <tr class="no-match" hidden><td colspan="6" class="empty">Tidak ada siswa yang cocok dengan pencarian.</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah / Ubah Siswa --}}
<div class="modal" id="modalSiswa" hidden
     data-reopen-mode="{{ $errors->any() ? old('_mode') : '' }}" data-reopen-id="{{ old('_id') }}">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('siswa.store') }}" data-crud-form
              data-store-url="{{ route('siswa.store') }}"
              data-update-url="{{ url('siswa/__ID__') }}"
              data-title-add="Tambah Siswa" data-title-edit="Ubah Siswa" novalidate>
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="_mode" value="tambah">
            <input type="hidden" name="_id" value="">

            <h2 class="modal-title" data-modal-title>Tambah Siswa</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="nis">NIS</label>
                    <input type="text" id="nis" name="nis" class="input @error('nis') is-invalid @enderror" value="{{ old('nis') }}" maxlength="20" required>
                    @error('nis')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="nama">Nama siswa</label>
                    <input type="text" id="nama" name="nama" class="input @error('nama') is-invalid @enderror" value="{{ old('nama') }}" maxlength="100" required>
                    @error('nama')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="jenis_kelamin">Jenis kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="input">
                        @foreach (['Laki-laki', 'Perempuan'] as $jk)
                            <option value="{{ $jk }}" @selected(old('jenis_kelamin') === $jk)>{{ $jk }}</option>
                        @endforeach
                    </select>
                    @error('jenis_kelamin')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="kelas_id">Kelas</label>
                    <select id="kelas_id" name="kelas_id" class="input">
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" @selected((string) old('kelas_id') === (string) $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kelas_id')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field field-full">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat" class="input @error('alamat') is-invalid @enderror" value="{{ old('alamat') }}" maxlength="255" required>
                    @error('alamat')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-soft" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
