<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::query()->orderBy('nama_kelas')->get();

        return view('classes.index', compact('kelas'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', Rule::unique('classes', 'nama_kelas')],
            'tingkat' => ['required', 'string', 'max:20'],
        ]);

        $kelas = Kelas::create($validated);

        return redirect('/kelas')->with('sukses', "Kelas {$kelas->nama_kelas} berhasil ditambahkan.");
    }

    public function edit(Kelas $kelas)
    {
        return view('classes.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', Rule::unique('classes', 'nama_kelas')->ignore($kelas->id)],
            'tingkat' => ['required', 'string', 'max:20'],
        ]);

        $kelas->update($validated);

        return redirect('/kelas')->with('sukses', "Kelas {$kelas->nama_kelas} berhasil diubah.");
    }

    public function destroy(Kelas $kelas)
    {
        if ($kelas->schedules()->exists()) {
            return redirect('/kelas')->with('gagal', "Kelas {$kelas->nama_kelas} tidak dapat dihapus karena masih terpakai pada jadwal.");
        }

        $nama = $kelas->nama_kelas;
        $kelas->delete();

        return redirect('/kelas')->with('sukses', "Kelas {$nama} berhasil dihapus.");
    }
}
