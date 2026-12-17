@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Master Data</p>
        <h1 class="page-title">Data Kelas</h1>
        <p class="page-sub">Atur kelas dan wali kelas sekolah.</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="modalKelas" data-mode="tambah">
        <x-icon name="plus" /> Tambah Kelas
    </button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Nama Kelas</th><th>Wali Kelas</th><th>Jumlah Siswa</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($kelas as $k)
                    <tr>
                        <td class="strong">{{ $k->nama }} @if ($k->is_demo)<span class="badge badge-demo">Demo</span>@endif</td>
                        <td>{{ $k->wali_kelas }}</td>
                        <td>{{ $k->siswa_count }} siswa</td>
                        <td>
                            @if ($k->is_demo)
                                <span class="muted">—</span>
                            @else
                                <div class="row-actions">
                                    <button type="button" class="icon-btn" title="Ubah"
                                        data-modal-open="modalKelas" data-mode="edit"
                                        data-record="{{ json_encode(['id' => $k->id, 'nama' => $k->nama, 'wali_kelas' => $k->wali_kelas]) }}">
                                        <x-icon name="pencil" />
                                    </button>
                                    <form method="POST" action="{{ route('kelas.destroy', $k) }}" data-confirm="Hapus kelas {{ $k->nama }}?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Hapus"><x-icon name="trash-2" /></button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="modalKelas" hidden
     data-reopen-mode="{{ $errors->any() ? old('_mode') : '' }}" data-reopen-id="{{ old('_id') }}">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('kelas.store') }}" data-crud-form
              data-store-url="{{ route('kelas.store') }}"
              data-update-url="{{ url('kelas/__ID__') }}"
              data-title-add="Tambah Kelas" data-title-edit="Ubah Kelas" novalidate>
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="_mode" value="tambah">
            <input type="hidden" name="_id" value="">

            <h2 class="modal-title" data-modal-title>Tambah Kelas</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="nama_kelas">Nama kelas</label>
                    <input type="text" id="nama_kelas" name="nama" class="input @error('nama') is-invalid @enderror" value="{{ old('nama') }}" maxlength="30" placeholder="Contoh: IX A" required>
                    @error('nama')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="wali_kelas">Wali kelas</label>
                    <input type="text" id="wali_kelas" name="wali_kelas" class="input @error('wali_kelas') is-invalid @enderror" value="{{ old('wali_kelas') }}" maxlength="100" required>
                    @error('wali_kelas')<small class="field-error">{{ $message }}</small>@enderror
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
