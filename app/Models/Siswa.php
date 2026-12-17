<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = ['nis', 'nama', 'jenis_kelamin', 'kelas_id', 'alamat', 'is_demo'];

    protected $casts = ['is_demo' => 'boolean'];

    // Relasi: siswa dimiliki oleh satu kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi: siswa memiliki banyak catatan absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }
}
