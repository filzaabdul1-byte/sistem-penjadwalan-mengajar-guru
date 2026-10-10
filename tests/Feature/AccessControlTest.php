<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_tidak_bisa_mengakses_halaman_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $guru = User::query()->where('email', 'guru1@sekolah.test')->firstOrFail();

        foreach (['/guru', '/guru/create', '/mapel', '/kelas', '/ruang', '/jadwal/create'] as $uri) {
            $this->actingAs($guru)->get($uri)->assertStatus(403);
        }
    }

    public function test_admin_bisa_mengakses_halaman_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@sekolah.test')->firstOrFail();

        foreach (['/guru', '/mapel', '/kelas', '/ruang', '/jadwal/create'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }
}
