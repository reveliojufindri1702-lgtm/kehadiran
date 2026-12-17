<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;

class RekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        $periode = in_array($request->query('periode'), ['harian', 'mingguan', 'bulanan'], true)
            ? $request->query('periode')
            : 'harian';

        $sekarang = today();

        switch ($periode) {
            case 'mingguan':
                $mulai = $sekarang->copy()->startOfWeek();
                $akhir = $sekarang->copy()->endOfWeek();
                $namaPeriode = 'minggu ini';
                break;
            case 'bulanan':
                $mulai = $sekarang->copy()->startOfMonth();
                $akhir = $sekarang->copy()->endOfMonth();
                $namaPeriode = 'bulan ini';
                break;
            default:
                $mulai = $sekarang->copy();
                $akhir = $sekarang->copy();
                $namaPeriode = 'hari ini';
        }

        $rentang = $mulai->toDateString();
        $sampai = $akhir->toDateString();

        $total = Absensi::whereBetween('tanggal', [$rentang, $sampai])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ringkasan = [];
        foreach (array_keys(Absensi::STATUS) as $status) {
            $ringkasan[$status] = (int) ($total[$status] ?? 0);
        }
        $semua = array_sum($ringkasan);
        $persenHadir = $semua > 0 ? round($ringkasan['hadir'] / $semua * 100) : 0;

        // Ringkasan per kelas
        $perKelas = Kelas::orderBy('id')->get()->map(function ($k) use ($rentang, $sampai) {
            $baris = Absensi::whereBetween('tanggal', [$rentang, $sampai])
                ->whereHas('siswa', fn ($q) => $q->where('kelas_id', $k->id))
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $hasil = ['nama' => $k->nama];
            foreach (array_keys(Absensi::STATUS) as $status) {
                $hasil[$status] = (int) ($baris[$status] ?? 0);
            }
            $jumlah = $hasil['hadir'] + $hasil['izin'] + $hasil['sakit'] + $hasil['alpa'];
            $hasil['persen'] = $jumlah > 0 ? round($hasil['hadir'] / $jumlah * 100) : 0;

            return $hasil;
        });

        return view('rekapitulasi.index', [
            'periode' => $periode,
            'namaPeriode' => $namaPeriode,
            'mulai' => $mulai,
            'akhir' => $akhir,
            'ringkasan' => $ringkasan,
            'semua' => $semua,
            'persenHadir' => $persenHadir,
            'perKelas' => $perKelas,
        ]);
    }
}
