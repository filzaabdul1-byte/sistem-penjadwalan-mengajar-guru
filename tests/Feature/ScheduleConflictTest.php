<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleConflictTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->admin = User::query()->where('email', 'admin@sekolah.test')->firstOrFail();
    }

    public function test_jadwal_valid_tersimpan(): void
    {
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->first()->id,
            'room_id' => Room::query()->first()->id,
            'hari' => 'Kamis',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
        ]);

        $response->assertRedirect('/jadwal');
        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('schedules', ['hari' => 'Kamis', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00']);
    }

    public function test_jadwal_bentrok_guru_ditolak(): void
    {
        // Budi sudah mengajar Senin 07:00-08:30.
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->where('kode_guru', 'G001')->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->where('nama_kelas', 'X-2')->first()->id,
            'room_id' => Room::query()->where('kode_ruang', 'R002')->first()->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:00',
        ]);

        $response->assertSessionHasErrors('jadwal');
        $this->assertStringContainsString('Bentrok: Guru', $response->getSession()->get('errors')->first('jadwal'));
        $this->assertDatabaseCount('schedules', 6);
    }

    public function test_jadwal_bentrok_kelas_ditolak(): void
    {
        // X-1 sudah diajar Senin 07:00-08:30.
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->where('kode_guru', 'G002')->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->where('nama_kelas', 'X-1')->first()->id,
            'room_id' => Room::query()->where('kode_ruang', 'R003')->first()->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:00',
        ]);

        $response->assertSessionHasErrors('jadwal');
        $this->assertStringContainsString('Bentrok: Kelas', $response->getSession()->get('errors')->first('jadwal'));
        $this->assertDatabaseCount('schedules', 6);
    }

    public function test_jadwal_bentrok_ruang_ditolak(): void
    {
        // R001 sudah dipakai Senin 07:00-08:30.
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->where('kode_guru', 'G002')->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->where('nama_kelas', 'X-2')->first()->id,
            'room_id' => Room::query()->where('kode_ruang', 'R001')->first()->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:00',
        ]);

        $response->assertSessionHasErrors('jadwal');
        $this->assertStringContainsString('Bentrok: Ruang', $response->getSession()->get('errors')->first('jadwal'));
        $this->assertDatabaseCount('schedules', 6);
    }

    public function test_jadwal_berurutan_tepat_diterima(): void
    {
        // Budi selesai 08:30; jadwal baru mulai tepat 08:30 tidak dianggap bentrok.
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->where('kode_guru', 'G001')->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->where('nama_kelas', 'X-2')->first()->id,
            'room_id' => Room::query()->where('kode_ruang', 'R002')->first()->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:30',
            'jam_selesai' => '10:00',
        ]);

        $response->assertRedirect('/jadwal');
        $this->assertDatabaseCount('schedules', 7);
    }

    public function test_jam_selesai_sama_dengan_jam_mulai_ditolak(): void
    {
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->first()->id,
            'room_id' => Room::query()->first()->id,
            'hari' => 'Kamis',
            'jam_mulai' => '09:00',
            'jam_selesai' => '09:00',
        ]);

        $response->assertSessionHasErrors('jam_selesai');
        $this->assertDatabaseCount('schedules', 6);
    }

    public function test_jam_selesai_sebelum_jam_mulai_ditolak(): void
    {
        $response = $this->actingAs($this->admin)->post('/jadwal', [
            'teacher_id' => Teacher::query()->first()->id,
            'subject_id' => Subject::query()->first()->id,
            'class_id' => Kelas::query()->first()->id,
            'room_id' => Room::query()->first()->id,
            'hari' => 'Kamis',
            'jam_mulai' => '09:00',
            'jam_selesai' => '08:00',
        ]);

        $response->assertSessionHasErrors('jam_selesai');
        $this->assertDatabaseCount('schedules', 6);
    }

    public function test_edit_mengabaikan_jadwal_itu_sendiri(): void
    {
        $jadwal = Schedule::query()->firstOrFail();

        $response = $this->actingAs($this->admin)->put('/jadwal/'.$jadwal->id, [
            'teacher_id' => $jadwal->teacher_id,
            'subject_id' => $jadwal->subject_id,
            'class_id' => $jadwal->class_id,
            'room_id' => $jadwal->room_id,
            'hari' => $jadwal->hari,
            'jam_mulai' => '07:30',
            'jam_selesai' => '09:00',
        ]);

        $response->assertRedirect('/jadwal');
        $this->assertDatabaseCount('schedules', 6);
        $this->assertSame('07:30', Schedule::query()->findOrFail($jadwal->id)->jam_mulai);
    }

    public function test_edit_dengan_bentrok_lain_ditolak(): void
    {
        // Ubah jadwal Ani (Senin 07:00-08:30, X-2, R002) agar bentrok dengan Budi (Senin 07:00-08:30).
        $jadwal = Schedule::query()->whereHas('teacher', fn ($query) => $query->where('kode_guru', 'G002'))->firstOrFail();

        $response = $this->actingAs($this->admin)->put('/jadwal/'.$jadwal->id, [
            'teacher_id' => $jadwal->teacher_id,
            'subject_id' => $jadwal->subject_id,
            'class_id' => Kelas::query()->where('nama_kelas', 'X-1')->first()->id,
            'room_id' => Room::query()->where('kode_ruang', 'R001')->first()->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:00',
        ]);

        $response->assertSessionHasErrors('jadwal');
        $this->assertDatabaseCount('schedules', 6);
    }
}
