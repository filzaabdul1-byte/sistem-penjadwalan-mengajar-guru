<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::query()->orderBy('kode_mapel')->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', Rule::unique('subjects', 'kode_mapel')],
            'nama_mapel' => ['required', 'string', 'max:100'],
        ]);

        $subject = Subject::create($validated);

        return redirect('/mapel')->with('sukses', "Mata pelajaran {$subject->nama_mapel} berhasil ditambahkan.");
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', Rule::unique('subjects', 'kode_mapel')->ignore($subject->id)],
            'nama_mapel' => ['required', 'string', 'max:100'],
        ]);

        $subject->update($validated);

        return redirect('/mapel')->with('sukses', "Mata pelajaran {$subject->nama_mapel} berhasil diubah.");
    }

    public function destroy(Subject $subject)
    {
        if ($subject->schedules()->exists()) {
            return redirect('/mapel')->with('gagal', "Mata pelajaran {$subject->nama_mapel} tidak dapat dihapus karena masih terpakai pada jadwal.");
        }

        $nama = $subject->nama_mapel;
        $subject->delete();

        return redirect('/mapel')->with('sukses', "Mata pelajaran {$nama} berhasil dihapus.");
    }
}
