<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dosen.index'))->assertOk()->assertSee('Belum ada data dosen.');
        $this->get(route('dosen.create'))->assertOk()->assertSee('Input Dosen');

        $this->post(route('dosen.store'), [
            'nidn' => '0123456789',
            'nama' => 'Dr. Sari',
            'alamat' => 'Bandung',
        ])->assertRedirect(route('dosen.index'));

        $dosen = Dosen::where('nidn', '0123456789')->firstOrFail();
        $this->assertDatabaseHas('dosen', ['id' => $dosen->id, 'nama' => 'Dr. Sari']);
        $this->get(route('dosen.edit', $dosen))->assertOk()->assertSee('Dr. Sari');

        $this->put(route('dosen.update', $dosen), [
            'nidn' => '0123456789',
            'nama' => 'Dr. Sari Updated',
            'alamat' => 'Jakarta',
        ])->assertRedirect(route('dosen.index'));

        $this->assertDatabaseHas('dosen', ['id' => $dosen->id, 'nama' => 'Dr. Sari Updated']);
        $this->delete(route('dosen.destroy', $dosen))->assertRedirect(route('dosen.index'));
        $this->assertDatabaseMissing('dosen', ['id' => $dosen->id]);
    }

    public function test_dosen_requires_unique_nidn_and_name(): void
    {
        $this->actingAs(User::factory()->create());
        Dosen::create(['nidn' => '0123456789', 'nama' => 'Dr. Sari']);

        $this->from(route('dosen.create'))->post(route('dosen.store'), [
            'nidn' => '0123456789',
            'nama' => '',
        ])->assertSessionHasErrors(['nidn', 'nama']);
    }

    public function test_matakuliah_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('matakuliah.index'))->assertOk()->assertSee('Belum ada data matakuliah.');
        $this->get(route('matakuliah.create'))->assertOk()->assertSee('Input Matakuliah');

        $this->post(route('matakuliah.store'), [
            'kode' => 'IF101',
            'nama' => 'Pemrograman Dasar',
            'sks' => 3,
        ])->assertRedirect(route('matakuliah.index'));

        $matakuliah = Matakuliah::where('kode', 'IF101')->firstOrFail();
        $this->assertDatabaseHas('matakuliah', ['id' => $matakuliah->id, 'sks' => 3]);
        $this->get(route('matakuliah.edit', $matakuliah))->assertOk()->assertSee('Pemrograman Dasar');

        $this->put(route('matakuliah.update', $matakuliah), [
            'kode' => 'IF101',
            'nama' => 'Algoritma Dasar',
            'sks' => 4,
        ])->assertRedirect(route('matakuliah.index'));

        $this->assertDatabaseHas('matakuliah', ['id' => $matakuliah->id, 'nama' => 'Algoritma Dasar', 'sks' => 4]);
        $this->delete(route('matakuliah.destroy', $matakuliah))->assertRedirect(route('matakuliah.index'));
        $this->assertDatabaseMissing('matakuliah', ['id' => $matakuliah->id]);
    }

    public function test_matakuliah_validates_unique_code_and_sks_range(): void
    {
        $this->actingAs(User::factory()->create());
        Matakuliah::create(['kode' => 'IF101', 'nama' => 'Pemrograman Dasar', 'sks' => 3]);

        $this->from(route('matakuliah.create'))->post(route('matakuliah.store'), [
            'kode' => 'IF101',
            'nama' => 'Algoritma Dasar',
            'sks' => 7,
        ])->assertSessionHasErrors(['kode', 'sks']);
    }

    public function test_academic_data_routes_require_authentication(): void
    {
        $this->get(route('dosen.index'))->assertRedirect(route('login'));
        $this->get(route('matakuliah.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_log_in_and_open_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->get(route('login'))->assertOk()->assertSee('Masuk ke dashboard Sistem Akademik.');
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk()->assertSee($user->name);
    }
}
