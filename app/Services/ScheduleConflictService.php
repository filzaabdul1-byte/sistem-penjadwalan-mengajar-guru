<?php

namespace App\Services;

use App\Models\Schedule;

class ScheduleConflictService
{
    /**
     * Cari jadwal yang bentrok dengan jadwal baru/diubah.
     *
     * @param  int|null  $ignoreId  abaikan jadwal tertentu (saat edit)
     * @return array<int, string> daftar pesan bentrok
     */
    public function findConflicts(
        int $teacherId,
        int $classId,
        int $roomId,
        string $hari,
        string $jamMulai,
        string $jamSelesai,
        ?int $ignoreId = null,
    ): array {
        $mulai = $this->toMinutes($jamMulai);
        $selesai = $this->toMinutes($jamSelesai);

        $messages = [];

        Schedule::query()
            ->with(['teacher', 'kelas', 'room'])
            ->where('hari', $hari)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->get()
            ->filter(fn (Schedule $schedule) => $this->toMinutes($schedule->jam_mulai) < $selesai
                && $this->toMinutes($schedule->jam_selesai) > $mulai)
            ->each(function (Schedule $schedule) use (&$messages, $teacherId, $classId, $roomId) {
                $waktu = $schedule->jam_mulai.'-'.$schedule->jam_selesai;

                if ($schedule->teacher_id === $teacherId) {
                    $messages[] = "Bentrok: Guru {$schedule->teacher->nama_lengkap} sudah mengajar kelas {$schedule->kelas->nama_kelas} pada {$schedule->hari} {$waktu}";
                }

                if ($schedule->class_id === $classId) {
                    $messages[] = "Bentrok: Kelas {$schedule->kelas->nama_kelas} sudah diajar guru {$schedule->teacher->nama_lengkap} pada {$schedule->hari} {$waktu}";
                }

                if ($schedule->room_id === $roomId) {
                    $messages[] = "Bentrok: Ruang {$schedule->room->nama_ruang} sudah dipakai guru {$schedule->teacher->nama_lengkap} pada {$schedule->hari} {$waktu}";
                }
            });

        return array_values(array_unique($messages));
    }

    /**
     * Konversi waktu "HH:MM" atau "HH:MM:SS" menjadi menit.
     */
    private function toMinutes(string $time): int
    {
        [$hour, $minute] = array_pad(explode(':', $time), 2, '0');

        return ((int) $hour) * 60 + (int) $minute;
    }
}
