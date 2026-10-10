<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleViewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_melihat_semua_jadwal(): void
    {
        $admin = User::query()->where('email', 'admin@sekolah.test')->firstOrFail();

        $response = $this->actingAs($admin)->get('/jadwal');

        $response->assertOk();
        $response->assertViewHas('schedules', fn ($schedules) => $schedules->count() === 6);
    }

    public function test_guru_hanya_melihat_jadwal_miliknya(): void
    {
        $guru = User::query()->where('email', 'guru1@sekolah.test')->firstOrFail();

        $response = $this->actingAs($guru)->get('/jadwal');

        $response->assertOk();
        $response->assertViewHas('schedules', function ($schedules) use ($guru) {
            return $schedules->count() === 2
                && $schedules->every(fn (Schedule $schedule) => $schedule->teacher_id === $guru->teacher_id);
        });
    }

    public function test_guru_hanya_melihat_jadwal_miliknya_di_tampilan_mingguan(): void
    {
        $guru = User::query()->where('email', 'guru2@sekolah.test')->firstOrFail();

        $response = $this->actingAs($guru)->get('/jadwal/mingguan');

        $response->assertOk();
        $response->assertViewHas('schedules', function ($schedules) use ($guru) {
            return $schedules->flatten()->count() === 2
                && $schedules->flatten()->every(fn (Schedule $schedule) => $schedule->teacher_id === $guru->teacher_id);
        });
    }

    public function test_filter_jadwal_berdasarkan_hari(): void
    {
        $admin = User::query()->where('email', 'admin@sekolah.test')->firstOrFail();

        $response = $this->actingAs($admin)->get('/jadwal?hari=Senin');

        $response->assertOk();
        $response->assertViewHas('schedules', function ($schedules) {
            return $schedules->count() === 3
                && $schedules->every(fn (Schedule $schedule) => $schedule->hari === 'Senin');
        });
    }

    public function test_filter_jadwal_berdasarkan_guru_dan_kelas(): void
    {
        $admin = User::query()->where('email', 'admin@sekolah.test')->firstOrFail();
        $guru = \App\Models\Teacher::query()->where('kode_guru', 'G001')->firstOrFail();
        $kelas = \App\Models\Kelas::query()->where('nama_kelas', 'XI-2')->firstOrFail();

        $response = $this->actingAs($admin)->get("/jadwal?guru={$guru->id}&kelas={$kelas->id}");

        $response->assertOk();
        $response->assertViewHas('schedules', function ($schedules) use ($guru) {
            return $schedules->count() === 1 && $schedules->first()->teacher_id === $guru->id;
        });
    }

    public function test_daftar_jadwal_kosong_menampilkan_pesan(): void
    {
        $guru = User::query()->where('email', 'guru3@sekolah.test')->firstOrFail();

        // Filter hari tanpa jadwal guru tersebut.
        $response = $this->actingAs($guru)->get('/jadwal?hari=Jumat');

        $response->assertOk();
        $response->assertViewHas('schedules', fn ($schedules) => $schedules->isEmpty());
    }
}
