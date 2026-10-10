<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        // Guru + akun login
        $teachers = collect([
            ['kode_guru' => 'G001', 'nama_lengkap' => 'Budi Santoso', 'status' => 'aktif'],
            ['kode_guru' => 'G002', 'nama_lengkap' => 'Ani Wijaya', 'status' => 'aktif'],
            ['kode_guru' => 'G003', 'nama_lengkap' => 'Citra Lestari', 'status' => 'aktif'],
        ])->map(fn (array $teacher) => Teacher::create($teacher));

        foreach ($teachers as $index => $teacher) {
            User::create([
                'name' => $teacher->nama_lengkap,
                'email' => 'guru'.($index + 1).'@sekolah.test',
                'password' => 'password123',
                'role' => 'guru',
                'teacher_id' => $teacher->id,
            ]);
        }

        // Mata pelajaran
        $subjects = collect([
            ['kode_mapel' => 'M001', 'nama_mapel' => 'Matematika'],
            ['kode_mapel' => 'M002', 'nama_mapel' => 'Bahasa Indonesia'],
            ['kode_mapel' => 'M003', 'nama_mapel' => 'Bahasa Inggris'],
            ['kode_mapel' => 'M004', 'nama_mapel' => 'IPA Terpadu'],
        ])->map(fn (array $subject) => Subject::create($subject));

        // Kelas
        $classes = collect([
            ['nama_kelas' => 'X-1', 'tingkat' => 'X'],
            ['nama_kelas' => 'X-2', 'tingkat' => 'X'],
            ['nama_kelas' => 'XI-1', 'tingkat' => 'XI'],
            ['nama_kelas' => 'XI-2', 'tingkat' => 'XI'],
        ])->map(fn (array $class) => Kelas::create($class));

        // Ruang
        $rooms = collect([
            ['kode_ruang' => 'R001', 'nama_ruang' => 'Ruang 101', 'status' => 'tersedia'],
            ['kode_ruang' => 'R002', 'nama_ruang' => 'Ruang 102', 'status' => 'tersedia'],
            ['kode_ruang' => 'R003', 'nama_ruang' => 'Ruang 201', 'status' => 'tersedia'],
            ['kode_ruang' => 'R004', 'nama_ruang' => 'Ruang 202', 'status' => 'tersedia'],
        ])->map(fn (array $room) => Room::create($room));

        // Jadwal contoh (tidak bentrok)
        collect([
            ['teacher_id' => $teachers[0]->id, 'subject_id' => $subjects[0]->id, 'class_id' => $classes[0]->id, 'room_id' => $rooms[0]->id, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30'],
            ['teacher_id' => $teachers[1]->id, 'subject_id' => $subjects[1]->id, 'class_id' => $classes[1]->id, 'room_id' => $rooms[1]->id, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30'],
            ['teacher_id' => $teachers[2]->id, 'subject_id' => $subjects[2]->id, 'class_id' => $classes[2]->id, 'room_id' => $rooms[2]->id, 'hari' => 'Senin', 'jam_mulai' => '09:00', 'jam_selesai' => '10:30'],
            ['teacher_id' => $teachers[0]->id, 'subject_id' => $subjects[0]->id, 'class_id' => $classes[3]->id, 'room_id' => $rooms[3]->id, 'hari' => 'Selasa', 'jam_mulai' => '08:00', 'jam_selesai' => '09:30'],
            ['teacher_id' => $teachers[1]->id, 'subject_id' => $subjects[3]->id, 'class_id' => $classes[0]->id, 'room_id' => $rooms[1]->id, 'hari' => 'Selasa', 'jam_mulai' => '10:00', 'jam_selesai' => '11:30'],
            ['teacher_id' => $teachers[2]->id, 'subject_id' => $subjects[2]->id, 'class_id' => $classes[1]->id, 'room_id' => $rooms[0]->id, 'hari' => 'Rabu', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00'],
        ])->each(fn (array $schedule) => Schedule::create($schedule));
    }
}
