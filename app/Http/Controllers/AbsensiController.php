<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::orderBy('id')->get();

        $tanggal = $request->query('tanggal');
        try {
            $tanggal = $tanggal ? Carbon::parse($tanggal)->toDateString() : today()->toDateString();
        } catch (\Throwable $e) {
            $tanggal = today()->toDateString();
        }

        $kelasId = $request->query('kelas_id');
        $daftarSiswa = collect();
        $statusTersimpan = collect();

        if ($kelasId && $kelas->contains('id', (int) $kelasId)) {
            $daftarSiswa = Siswa::where('kelas_id', $kelasId)->orderBy('nis')->get();
            $statusTersimpan = Absensi::whereDate('tanggal', $tanggal)
                ->whereIn('siswa_id', $daftarSiswa->pluck('id'))
                ->pluck('status', 'siswa_id');
        } else {
            $kelasId = null;
        }

        $riwayat = Absensi::with('siswa.kelas')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('absensi.index', compact(
            'kelas', 'tanggal', 'kelasId', 'daftarSiswa', 'statusTersimpan', 'riwayat'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'array', 'min:1'],
            'status.*' => ['required', Rule::in(array_keys(Absensi::STATUS))],
        ], $this->pesanValidasi() + [
            'status.required' => 'Pilih kelas yang memiliki siswa terlebih dahulu.',
            'status.min' => 'Pilih kelas yang memiliki siswa terlebih dahulu.',
        ], [
            'kelas_id' => 'Kelas',
            'tanggal' => 'Tanggal',
            'status.*' => 'Status kehadiran',
        ]);

        $tanggal = Carbon::parse($request->tanggal)->toDateString();

        // Hanya siswa yang memang berada di kelas terpilih yang boleh disimpan
        $idSiswaValid = Siswa::where('kelas_id', $request->kelas_id)->pluck('id')->all();

        $jumlah = 0;
        foreach ($request->status as $siswaId => $status) {
            if (!in_array((int) $siswaId, $idSiswaValid, true)) {
                continue;
            }

            Absensi::updateOrCreate(
                ['siswa_id' => $siswaId, 'tanggal' => $tanggal],
                ['status' => $status]
            );
            $jumlah++;
        }

        return redirect()
            ->route('absensi.index', ['kelas_id' => $request->kelas_id, 'tanggal' => $tanggal])
            ->with('success', "Absensi {$jumlah} siswa berhasil disimpan.");
    }
}
