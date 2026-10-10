<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::query()->with('user')->orderBy('kode_guru')->get();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_guru' => ['required', 'string', 'max:20', Rule::unique('teachers', 'kode_guru')],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $teacher = Teacher::create([
            'kode_guru' => $validated['kode_guru'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'status' => $validated['status'],
        ]);

        User::create([
            'name' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'guru',
            'teacher_id' => $teacher->id,
        ]);

        return redirect('/guru')->with('sukses', "Guru {$teacher->nama_lengkap} berhasil ditambahkan beserta akun login.");
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'kode_guru' => ['required', 'string', 'max:20', Rule::unique('teachers', 'kode_guru')->ignore($teacher->id)],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $teacher->update($validated);

        if ($teacher->user) {
            $teacher->user->update(['name' => $validated['nama_lengkap']]);
        }

        return redirect('/guru')->with('sukses', "Data guru {$teacher->nama_lengkap} berhasil diubah.");
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->schedules()->exists()) {
            return redirect('/guru')->with('gagal', "Guru {$teacher->nama_lengkap} tidak dapat dihapus karena masih terpakai pada jadwal.");
        }

        $nama = $teacher->nama_lengkap;
        $teacher->delete();

        return redirect('/guru')->with('sukses', "Guru {$nama} berhasil dihapus.");
    }
}
