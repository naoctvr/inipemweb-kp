<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Livewire\Admin\MahasiswaManager;
use Livewire\Livewire;

class MahasiswaValidationTest extends TestCase
{
    use RefreshDatabase;

    private $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    /**
     * Test valid student NIM (H1D024115) passes validation.
     */
    public function test_valid_nim_passes()
    {
        $this->actingAs($this->adminUser);

        Livewire::test(MahasiswaManager::class)
            ->set('nama', 'Aditya Pratama')
            ->set('nim', 'H1D024115')
            ->set('email', 'aditya@test.com')
            ->set('program_studi', 'Informatika')
            ->set('angkatan', '2024')
            ->set('no_hp', '081234567890')
            ->set('status_aktif', true)
            ->call('store')
            ->assertHasNoErrors(['nim']);

        $this->assertDatabaseHas('mahasiswas', [
            'nim' => 'H1D024115',
            'nama' => 'Aditya Pratama',
        ]);
    }

    /**
     * Test invalid NIM without H1D0 prefix fails.
     */
    public function test_invalid_nim_no_prefix_fails()
    {
        $this->actingAs($this->adminUser);

        Livewire::test(MahasiswaManager::class)
            ->set('nama', 'Aditya Pratama')
            ->set('nim', 'A1D024115')
            ->set('email', 'aditya@test.com')
            ->set('program_studi', 'Informatika')
            ->set('angkatan', '2024')
            ->set('no_hp', '081234567890')
            ->set('status_aktif', true)
            ->call('store')
            ->assertHasErrors(['nim' => 'regex']);
    }

    /**
     * Test invalid NIM that is too short fails.
     */
    public function test_invalid_nim_too_short_fails()
    {
        $this->actingAs($this->adminUser);

        Livewire::test(MahasiswaManager::class)
            ->set('nama', 'Aditya Pratama')
            ->set('nim', 'H1D02411')
            ->set('email', 'aditya@test.com')
            ->set('program_studi', 'Informatika')
            ->set('angkatan', '2024')
            ->set('no_hp', '081234567890')
            ->set('status_aktif', true)
            ->call('store')
            ->assertHasErrors(['nim' => 'regex']);
    }

    /**
     * Test invalid NIM that is too long fails.
     */
    public function test_invalid_nim_too_long_fails()
    {
        $this->actingAs($this->adminUser);

        Livewire::test(MahasiswaManager::class)
            ->set('nama', 'Aditya Pratama')
            ->set('nim', 'H1D0241155')
            ->set('email', 'aditya@test.com')
            ->set('program_studi', 'Informatika')
            ->set('angkatan', '2024')
            ->set('no_hp', '081234567890')
            ->set('status_aktif', true)
            ->call('store')
            ->assertHasErrors(['nim' => 'regex']);
    }

    /**
     * Test invalid NIM with lowercase prefix fails.
     */
    public function test_invalid_nim_lowercase_fails()
    {
        $this->actingAs($this->adminUser);

        Livewire::test(MahasiswaManager::class)
            ->set('nama', 'Aditya Pratama')
            ->set('nim', 'h1d024115')
            ->set('email', 'aditya@test.com')
            ->set('program_studi', 'Informatika')
            ->set('angkatan', '2024')
            ->set('no_hp', '081234567890')
            ->set('status_aktif', true)
            ->call('store')
            ->assertHasErrors(['nim' => 'regex']);
    }

    /**
     * Test editing a student with their own NIM does not throw unique validation error.
     */
    public function test_edit_student_keeps_own_nim()
    {
        $this->actingAs($this->adminUser);

        // 1. Create a student
        $studentUser = User::create([
            'name' => 'Existing Student',
            'email' => 'existing@test.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $mahasiswa = Mahasiswa::create([
            'user_id' => $studentUser->id,
            'nim' => 'H1D024115',
            'nama' => 'Existing Student',
            'email' => 'existing@test.com',
            'program_studi' => 'Informatika',
            'angkatan' => '2024',
            'no_hp' => '081234567890',
            'status_aktif' => true,
        ]);

        // 2. Edit the student with same NIM and check if it succeeds
        Livewire::test(MahasiswaManager::class)
            ->call('edit', $mahasiswa->id)
            ->set('nama', 'Existing Student Edited')
            ->call('store')
            ->assertHasNoErrors(['nim']);

        $this->assertDatabaseHas('mahasiswas', [
            'id' => $mahasiswa->id,
            'nama' => 'Existing Student Edited',
            'nim' => 'H1D024115',
        ]);
    }
}
