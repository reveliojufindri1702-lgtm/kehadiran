<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = today();

        $totalSiswa = Siswa::count();

        $hariIniPerStatus = Absensi::whereDate('tanggal', $hariIni)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Statistik 7 hari terakhir (jumlah siswa hadir per hari)
        $label = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = $hariIni->copy()->subDays($i);
            $label[] = $tanggal->translatedFormat('D');
            $data[] = Absensi::whereDate('tanggal', $tanggal)->where('status', 'hadir')->count();
        }

        // Komposisi seluruh catatan
        $komposisiRaw = Absensi::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $komposisi = [];
        foreach (array_keys(Absensi::STATUS) as $status) {
            $komposisi[] = (int) ($komposisiRaw[$status] ?? 0);
        }

        $terbaru = Absensi::with('siswa.kelas')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'totalSiswa' => $totalSiswa,
            'hadir' => (int) ($hariIniPerStatus['hadir'] ?? 0),
            'izin' => (int) ($hariIniPerStatus['izin'] ?? 0),
            'sakit' => (int) ($hariIniPerStatus['sakit'] ?? 0),
            'alpa' => (int) ($hariIniPerStatus['alpa'] ?? 0),
            'chartLabel' => $label,
            'chartData' => $data,
            'komposisi' => $komposisi,
            'terbaru' => $terbaru,
        ]);
    }
}
