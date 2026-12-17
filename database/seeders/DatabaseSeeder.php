<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data contoh (ditandai "Demo" di aplikasi).
     */
    public function run(): void
    {
        $kelas = [];
        foreach ([
            ['VII A',  'Ibu Rina Kartika, S.Pd.'],
            ['VII B',  'Bapak Dedi Firmansyah, S.Pd.'],
            ['VIII A', 'Ibu Nurul Hidayati, S.Pd.'],
            ['VIII B', 'Bapak Arif Setiawan, S.Pd.'],
        ] as [$nama, $wali]) {
            $kelas[$nama] = Kelas::updateOrCreate(
                ['nama' => $nama],
                ['wali_kelas' => $wali, 'is_demo' => true]
            );
        }

        $siswa = [];
        foreach ([
            ['102501', 'Aditya Pratama',  'Laki-laki', 'VII A',  'Antapani, Bandung'],
            ['102502', 'Nadia Putri',     'Perempuan', 'VII A',  'Cicadas, Bandung'],
            ['102503', 'Rizky Ramadhan',  'Laki-laki', 'VII A',  'Cibiru, Bandung'],
            ['102504', 'Salsabila Zahra', 'Perempuan', 'VII B',  'Ujungberung, Bandung'],
            ['102505', 'Fajar Maulana',   'Laki-laki', 'VII B',  'Arcamanik, Bandung'],
            ['102506', 'Alya Maharani',   'Perempuan', 'VIII A', 'Dago, Bandung'],
            ['102507', 'Bima Saputra',    'Laki-laki', 'VIII A', 'Buah Batu, Bandung'],
            ['102508', 'Kirana Dewi',     'Perempuan', 'VIII B', 'Sukajadi, Bandung'],
        ] as [$nis, $nama, $jk, $namaKelas, $alamat]) {
            $siswa[$nis] = Siswa::updateOrCreate(
                ['nis' => $nis],
                [
                    'nama' => $nama,
                    'jenis_kelamin' => $jk,
                    'kelas_id' => $kelas[$namaKelas]->id,
                    'alamat' => $alamat,
                    'is_demo' => true,
                ]
            );
        }

        // Contoh absensi hari ini
        foreach (['102501', '102502', '102503'] as $nis) {
            Absensi::updateOrCreate(
                ['siswa_id' => $siswa[$nis]->id, 'tanggal' => today()->toDateString()],
                ['status' => 'hadir']
            );
        }
    }
}
