<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::query()->orderBy('kode_ruang')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_ruang' => ['required', 'string', 'max:20', Rule::unique('rooms', 'kode_ruang')],
            'nama_ruang' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['tersedia', 'tidak tersedia'])],
        ]);

        $room = Room::create($validated);

        return redirect('/ruang')->with('sukses', "Ruang {$room->nama_ruang} berhasil ditambahkan.");
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'kode_ruang' => ['required', 'string', 'max:20', Rule::unique('rooms', 'kode_ruang')->ignore($room->id)],
            'nama_ruang' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['tersedia', 'tidak tersedia'])],
        ]);

        $room->update($validated);

        return redirect('/ruang')->with('sukses', "Ruang {$room->nama_ruang} berhasil diubah.");
    }

    public function destroy(Room $room)
    {
        if ($room->schedules()->exists()) {
            return redirect('/ruang')->with('gagal', "Ruang {$room->nama_ruang} tidak dapat dihapus karena masih terpakai pada jadwal.");
        }

        $nama = $room->nama_ruang;
        $room->delete();

        return redirect('/ruang')->with('sukses', "Ruang {$nama} berhasil dihapus.");
    }
}
