<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanKP;
use Livewire\Livewire;
use App\Livewire\Mahasiswa\PengajuanForm;

class QuotaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test lecturer quota validation rule.
     */
    public function test_lecturer_quota_validation()
    {
        // 1. Create a lecturer with quota = 5
        $dosenUser = User::create([
            'name' => 'Dosen Test',
            'email' => 'dosentest@kp.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
        ]);

        $dosen = Dosen::create([
            'user_id' => $dosenUser->id,
            'nama' => 'Dosen Test',
            'nidn' => '123456',
            'email' => 'dosentest@kp.com',
            'no_hp' => '0812345678',
            'bidang_keahlian' => 'IT',
            'status' => true,
            'kuota_bimbingan' => 5,
        ]);

        // 2. Submit 5 applications for 5 different students
        for ($i = 1; $i <= 5; $i++) {
            $studentUser = User::create([
                'name' => "Student $i",
                'email' => "student$i@kp.com",
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
            ]);

            $mahasiswa = Mahasiswa::create([
                'user_id' => $studentUser->id,
                'nim' => "210001000$i",
                'nama' => "Student $i",
                'email' => "student$i@kp.com",
                'program_studi' => 'IF',
                'angkatan' => '2023',
                'no_hp' => '081234567',
                'status_aktif' => true,
            ]);

            PengajuanKP::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $dosen->id,
                'judul_kp' => "KP $i",
                'nama_instansi' => 'PT Test',
                'alamat_instansi' => 'Jl Test',
                'pembimbing_lapangan' => 'Pak Test',
                'kontak_pembimbing_lapangan' => '0812',
                'tanggal_mulai' => now()->toDateString(),
                'tanggal_selesai' => now()->addMonths(3)->toDateString(),
                'deskripsi_pekerjaan' => 'Test',
                'status_pengajuan' => 'diajukan',
                'status_persetujuan_dosen' => 'menunggu',
            ]);
        }

        // Fresh retrieve
        $dosen->refresh();
        $this->assertEquals(0, $dosen->sisa_slot);

        // 3. Now try to submit a 6th application and assert it fails quota validation
        $sixthStudentUser = User::create([
            'name' => "Student 6",
            'email' => "student6@kp.com",
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $sixthMahasiswa = Mahasiswa::create([
            'user_id' => $sixthStudentUser->id,
            'nim' => "2100010006",
            'nama' => "Student 6",
            'email' => "student6@kp.com",
            'program_studi' => 'IF',
            'angkatan' => '2023',
            'no_hp' => '081234567',
            'status_aktif' => true,
        ]);

        $this->actingAs($sixthStudentUser);

        Livewire::test(PengajuanForm::class)
            ->set('judul_kp', 'KP 6')
            ->set('nama_instansi', 'PT Test 6')
            ->set('alamat_instansi', 'Jl Test 6')
            ->set('pembimbing_lapangan', 'Pak Test 6')
            ->set('kontak_pembimbing_lapangan', '0812')
            ->set('tanggal_mulai', now()->toDateString())
            ->set('tanggal_selesai', now()->addMonths(3)->toDateString())
            ->set('deskripsi_pekerjaan', 'Test 6')
            ->set('dosen_id', $dosen->id)
            ->call('save', true)
            ->assertHasErrors(['dosen_id' => 'Kuota dosen pembimbing sudah penuh. Silakan pilih dosen lain.']);
    }
}
