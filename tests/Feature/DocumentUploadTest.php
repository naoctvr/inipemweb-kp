<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\PengajuanKP;
use App\Models\DokumenKP;
use Livewire\Livewire;
use App\Livewire\Mahasiswa\DokumenUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_upload_document()
    {
        Storage::fake('public');

        // Create student user
        $studentUser = User::create([
            'name' => 'Student Test',
            'email' => 'student@kp.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $mahasiswa = Mahasiswa::create([
            'user_id' => $studentUser->id,
            'nim' => '2100010001',
            'nama' => 'Student Test',
            'email' => 'student@kp.com',
            'program_studi' => 'IF',
            'angkatan' => '2023',
            'no_hp' => '081234567',
            'status_aktif' => true,
        ]);

        // Create dosen user and lecturer
        $dosenUser = User::create([
            'name' => 'Dosen Test',
            'email' => 'dosentest@kp.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
        ]);

        $dosen = \App\Models\Dosen::create([
            'user_id' => $dosenUser->id,
            'nama' => 'Dosen Test',
            'nidn' => '123456',
            'email' => 'dosentest@kp.com',
            'no_hp' => '0812345678',
            'bidang_keahlian' => 'IT',
            'status' => true,
            'kuota_bimbingan' => 5,
        ]);

        // Create active application
        $pengajuan = PengajuanKP::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul_kp' => 'Redesign Website',
            'nama_instansi' => 'PT Test',
            'alamat_instansi' => 'Jl Test',
            'pembimbing_lapangan' => 'Pak Test',
            'kontak_pembimbing_lapangan' => '0812',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addMonths(3)->toDateString(),
            'deskripsi_pekerjaan' => 'Test',
            'status_pengajuan' => 'kp_berlangsung',
            'status_persetujuan_dosen' => 'disetujui',
        ]);

        $this->actingAs($studentUser);

        $file = UploadedFile::fake()->create('surat_pengajuan.pdf', 100);

        $t = Livewire::test(DokumenUpload::class)
            ->set('file_surat_pengajuan', $file)
            ->call('unggah', 'surat_pengajuan')
            ->assertHasNoErrors();

        // Verify the file was stored
        $document = DokumenKP::where('pengajuan_kp_id', $pengajuan->id)
            ->where('jenis_dokumen', 'surat_pengajuan')
            ->first();

        $this->assertNotNull($document);
        $this->assertEquals('surat_pengajuan.pdf', $document->nama_file);
        Storage::disk('public')->assertExists($document->path_file);
    }

    public function test_student_laporan_kp_cannot_be_image()
    {
        Storage::fake('public');

        $studentUser = User::create([
            'name' => 'Student Test',
            'email' => 'student@kp.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $mahasiswa = Mahasiswa::create([
            'user_id' => $studentUser->id,
            'nim' => '2100010001',
            'nama' => 'Student Test',
            'email' => 'student@kp.com',
            'program_studi' => 'IF',
            'angkatan' => '2023',
            'no_hp' => '081234567',
            'status_aktif' => true,
        ]);

        $dosenUser = User::create([
            'name' => 'Dosen Test',
            'email' => 'dosentest@kp.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
        ]);

        $dosen = \App\Models\Dosen::create([
            'user_id' => $dosenUser->id,
            'nama' => 'Dosen Test',
            'nidn' => '123456',
            'email' => 'dosentest@kp.com',
            'no_hp' => '0812345678',
            'bidang_keahlian' => 'IT',
            'status' => true,
            'kuota_bimbingan' => 5,
        ]);

        $pengajuan = PengajuanKP::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'judul_kp' => 'Redesign Website',
            'nama_instansi' => 'PT Test',
            'alamat_instansi' => 'Jl Test',
            'pembimbing_lapangan' => 'Pak Test',
            'kontak_pembimbing_lapangan' => '0812',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addMonths(3)->toDateString(),
            'deskripsi_pekerjaan' => 'Test',
            'status_pengajuan' => 'kp_berlangsung',
            'status_persetujuan_dosen' => 'disetujui',
        ]);

        $this->actingAs($studentUser);

        $imageFile = UploadedFile::fake()->create('laporan.jpg', 100);

        Livewire::test(DokumenUpload::class)
            ->set('file_laporan_kp', $imageFile)
            ->call('unggah', 'laporan_kp')
            ->assertHasErrors(['file_laporan_kp']);
    }

    public function test_student_cannot_upload_without_active_proposal()
    {
        Storage::fake('public');

        $studentUser = User::create([
            'name' => 'Student Test',
            'email' => 'student@kp.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        $mahasiswa = Mahasiswa::create([
            'user_id' => $studentUser->id,
            'nim' => '2100010001',
            'nama' => 'Student Test',
            'email' => 'student@kp.com',
            'program_studi' => 'IF',
            'angkatan' => '2023',
            'no_hp' => '081234567',
            'status_aktif' => true,
        ]);

        $this->actingAs($studentUser);

        $file = UploadedFile::fake()->create('surat_pengajuan.pdf', 100);

        Livewire::test(DokumenUpload::class)
            ->set('file_surat_pengajuan', $file)
            ->call('unggah', 'surat_pengajuan');
        
        $this->assertContains('error', session()->get('_flash.new'));
    }
}
