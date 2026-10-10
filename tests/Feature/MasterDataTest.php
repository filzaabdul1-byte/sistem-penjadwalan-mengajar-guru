<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Room;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->admin = User::query()->where('email', 'admin@sekolah.test')->firstOrFail();
    }

    public function test_guru_masih_dipakai_jadwal_tidak_bisa_dihapus(): void
    {
        $teacher = Teacher::query()->where('kode_guru', 'G001')->firstOrFail();

        $response = $this->actingAs($this->admin)->delete('/guru/'.$teacher->id);

        $response->assertRedirect('/guru');
        $response->assertSessionHas('gagal');
        $this->assertDatabaseHas('teachers', ['id' => $teacher->id]);
    }

    public function test_mapel_masih_dipakai_jadwal_tidak_bisa_dihapus(): void
    {
        $subject = Subject::query()->where('kode_mapel', 'M001')->firstOrFail();

        $response = $this->actingAs($this->admin)->delete('/mapel/'.$subject->id);

        $response->assertRedirect('/mapel');
        $response->assertSessionHas('gagal');
        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);
    }

    public function test_kelas_masih_dipakai_jadwal_tidak_bisa_dihapus(): void
    {
        $kelas = Kelas::query()->where('nama_kelas', 'X-1')->firstOrFail();

        $response = $this->actingAs($this->admin)->delete('/kelas/'.$kelas->id);

        $response->assertRedirect('/kelas');
        $response->assertSessionHas('gagal');
        $this->assertDatabaseHas('classes', ['id' => $kelas->id]);
    }

    public function test_ruang_masih_dipakai_jadwal_tidak_bisa_dihapus(): void
    {
        $room = Room::query()->where('kode_ruang', 'R001')->firstOrFail();

        $response = $this->actingAs($this->admin)->delete('/ruang/'.$room->id);

        $response->assertRedirect('/ruang');
        $response->assertSessionHas('gagal');
        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_guru_baru_dapat_akun_login(): void
    {
        $response = $this->actingAs($this->admin)->post('/guru', [
            'kode_guru' => 'G004',
            'nama_lengkap' => 'Dewi Anggraini',
            'status' => 'aktif',
            'email' => 'guru4@sekolah.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/guru');

        $teacher = Teacher::query()->where('kode_guru', 'G004')->firstOrFail();
        $user = User::query()->where('email', 'guru4@sekolah.test')->firstOrFail();

        $this->assertSame('guru', $user->role);
        $this->assertSame($teacher->id, $user->teacher_id);
        $this->assertTrue(\Hash::check('password123', $user->password));
    }

    public function test_kode_guru_unik_saubah_abaikan_id_sendiri(): void
    {
        $teacher = Teacher::query()->where('kode_guru', 'G001')->firstOrFail();
        $other = Teacher::query()->where('kode_guru', 'G002')->firstOrFail();

        // Kode milik guru lain -> ditolak.
        $this->actingAs($this->admin)
            ->put('/guru/'.$teacher->id, ['kode_guru' => 'G002', 'nama_lengkap' => $teacher->nama_lengkap, 'status' => 'aktif'])
            ->assertSessionHasErrors('kode_guru');

        // Kode miliknya sendiri -> diterima.
        $this->actingAs($this->admin)
            ->put('/guru/'.$other->id, ['kode_guru' => 'G002', 'nama_lengkap' => $other->nama_lengkap, 'status' => 'aktif'])
            ->assertRedirect('/guru');
    }

    public function test_ruang_baru_tersimpan(): void
    {
        $response = $this->actingAs($this->admin)->post('/ruang', [
            'kode_ruang' => 'R005',
            'nama_ruang' => 'Ruang 301',
            'status' => 'tersedia',
        ]);

        $response->assertRedirect('/ruang');
        $this->assertDatabaseHas('rooms', ['kode_ruang' => 'R005', 'nama_ruang' => 'Ruang 301']);
    }
}
