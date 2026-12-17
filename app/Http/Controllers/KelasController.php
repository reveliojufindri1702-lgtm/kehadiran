<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::withCount('siswa')->orderBy('id')->get();

        return view('kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesanValidasi(), $this->atribut());

        Kelas::create($data + ['is_demo' => false]);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil disimpan.');
    }

    public function update(Request $request, Kelas $kelas)
    {
        if ($kelas->is_demo) {
            return redirect()->route('kelas.index')->with('error', 'Data demo tidak dapat diubah.');
        }

        $data = $request->validate($this->aturan($kelas->id), $this->pesanValidasi(), $this->atribut());

        $kelas->update($data);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        if ($kelas->is_demo) {
            return redirect()->route('kelas.index')->with('error', 'Data demo tidak dapat dihapus.');
        }

        if ($kelas->siswa()->exists()) {
            return redirect()->route('kelas.index')
                ->with('error', 'Kelas masih memiliki siswa. Pindahkan atau hapus siswanya terlebih dahulu.');
        }

        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil dihapus.');
    }

    private function aturan(?int $ignoreId = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:30', Rule::unique('kelas', 'nama')->ignore($ignoreId)],
            'wali_kelas' => ['required', 'string', 'max:100'],
        ];
    }

    private function atribut(): array
    {
        return ['nama' => 'Nama kelas', 'wali_kelas' => 'Wali kelas'];
    }
}
