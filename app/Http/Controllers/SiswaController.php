<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->orderBy('nis')->get();
        $kelas = Kelas::orderBy('id')->get();

        return view('siswa.index', compact('siswa', 'kelas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesanValidasi(), $this->atribut());

        Siswa::create($data + ['is_demo' => false]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil disimpan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        if ($siswa->is_demo) {
            return redirect()->route('siswa.index')->with('error', 'Data demo tidak dapat diubah.');
        }

        $data = $request->validate($this->aturan($siswa->id), $this->pesanValidasi(), $this->atribut());

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->is_demo) {
            return redirect()->route('siswa.index')->with('error', 'Data demo tidak dapat dihapus.');
        }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function aturan(?int $ignoreId = null): array
    {
        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($ignoreId)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'alamat' => ['required', 'string', 'max:255'],
        ];
    }

    private function atribut(): array
    {
        return [
            'nis' => 'NIS',
            'nama' => 'Nama siswa',
            'jenis_kelamin' => 'Jenis kelamin',
            'kelas_id' => 'Kelas',
            'alamat' => 'Alamat',
        ];
    }
}
