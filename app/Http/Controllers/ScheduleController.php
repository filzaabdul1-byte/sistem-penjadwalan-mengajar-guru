<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Kelas;
use App\Models\Room;
use App\Models\Teacher;
use App\Services\ScheduleConflictService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function __construct(private ScheduleConflictService $conflictService)
    {
    }

    public function index(Request $request)
    {
        $gurus = Teacher::query()->orderBy('nama_lengkap')->get();
        $mapels = Subject::query()->orderBy('nama_mapel')->get();
        $kelases = Kelas::query()->orderBy('nama_kelas')->get();

        $schedules = Schedule::query()
            ->with(['teacher', 'subject', 'kelas', 'room'])
            ->when($request->filled('guru'), fn ($query) => $query->where('teacher_id', $request->integer('guru')))
            ->when($request->filled('kelas'), fn ($query) => $query->where('class_id', $request->integer('kelas')))
            ->when($request->filled('mapel'), fn ($query) => $query->where('subject_id', $request->integer('mapel')))
            ->when($request->filled('hari'), fn ($query) => $query->where('hari', $request->string('hari')))
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->where('teacher_id', $request->user()->teacher_id))
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('jam_mulai')
            ->get();

        $filters = $request->only(['guru', 'kelas', 'mapel', 'hari']);

        return view('schedules.index', compact('schedules', 'gurus', 'mapels', 'kelases', 'filters'));
    }

    public function create()
    {
        return view('schedules.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        $conflicts = $this->conflictService->findConflicts(
            (int) $validated['teacher_id'],
            (int) $validated['class_id'],
            (int) $validated['room_id'],
            $validated['hari'],
            $validated['jam_mulai'],
            $validated['jam_selesai'],
        );

        if ($conflicts !== []) {
            return back()
                ->withErrors(['jadwal' => implode(' ', $conflicts)])
                ->with('gagal', implode(' ', $conflicts))
                ->withInput();
        }

        Schedule::create($validated);

        return redirect('/jadwal')->with('sukses', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $jadwal)
    {
        return view('schedules.edit', array_merge($this->formData(), ['jadwal' => $jadwal]));
    }

    public function update(Request $request, Schedule $jadwal)
    {
        $validated = $this->validateSchedule($request);

        $conflicts = $this->conflictService->findConflicts(
            (int) $validated['teacher_id'],
            (int) $validated['class_id'],
            (int) $validated['room_id'],
            $validated['hari'],
            $validated['jam_mulai'],
            $validated['jam_selesai'],
            $jadwal->id,
        );

        if ($conflicts !== []) {
            return back()
                ->withErrors(['jadwal' => implode(' ', $conflicts)])
                ->with('gagal', implode(' ', $conflicts))
                ->withInput();
        }

        $jadwal->update($validated);

        return redirect('/jadwal')->with('sukses', 'Jadwal berhasil diubah.');
    }

    public function destroy(Schedule $jadwal)
    {
        $jadwal->delete();

        return redirect('/jadwal')->with('sukses', 'Jadwal berhasil dihapus.');
    }

    public function weekly(Request $request)
    {
        $schedules = Schedule::query()
            ->with(['teacher', 'subject', 'kelas', 'room'])
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->where('teacher_id', $request->user()->teacher_id))
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('schedules.mingguan', compact('schedules'));
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'teacher_id' => ['required', 'integer', Rule::exists('teachers', 'id')],
            'subject_id' => ['required', 'integer', Rule::exists('subjects', 'id')],
            'class_id' => ['required', 'integer', Rule::exists('classes', 'id')],
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')],
            'hari' => ['required', Rule::in(Schedule::HARI)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);
    }

    private function formData(): array
    {
        return [
            'gurus' => Teacher::query()->orderBy('nama_lengkap')->get(),
            'mapels' => Subject::query()->orderBy('nama_mapel')->get(),
            'kelases' => Kelas::query()->orderBy('nama_kelas')->get(),
            'rooms' => Room::query()->orderBy('kode_ruang')->get(),
            'haris' => Schedule::HARI,
        ];
    }
}
