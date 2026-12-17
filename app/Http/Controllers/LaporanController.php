<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = [
            'siswa_id' => $request->query('siswa_id'),
            'kelas_id' => $request->query('kelas_id'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ];

        $query = Absensi::with('siswa.kelas');

        if ($filter['siswa_id']) {
            $query->where('siswa_id', $filter['siswa_id']);
        }
        if ($filter['kelas_id']) {
            $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $filter['kelas_id']));
        }
        if ($filter['dari']) {
            $query->whereDate('tanggal', '>=', $filter['dari']);
        }
        if ($filter['sampai']) {
            $query->whereDate('tanggal', '<=', $filter['sampai']);
        }

        $laporan = $query->orderByDesc('tanggal')->orderByDesc('id')->get();

        return view('laporan.index', [
            'laporan' => $laporan,
            'filter' => $filter,
            'daftarSiswa' => Siswa::orderBy('nama')->get(),
            'daftarKelas' => Kelas::orderBy('id')->get(),
        ]);
    }
}
