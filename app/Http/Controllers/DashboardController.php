<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $statistik = [
                'Guru' => Teacher::query()->count(),
                'Mata Pelajaran' => Subject::query()->count(),
                'Kelas' => Kelas::query()->count(),
                'Ruang' => Room::query()->count(),
                'Jadwal' => Schedule::query()->count(),
            ];

            return view('dashboard', compact('statistik'));
        }

        $totalJadwal = $user->teacher_id
            ? Schedule::query()->where('teacher_id', $user->teacher_id)->count()
            : 0;

        $statistik = ['Jadwal Mengajar Saya' => $totalJadwal];

        return view('dashboard', compact('statistik'));
    }
}
