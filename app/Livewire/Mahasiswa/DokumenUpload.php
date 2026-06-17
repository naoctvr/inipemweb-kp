<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\PengajuanKP;
use App\Models\DokumenKP;
use Illuminate\Support\Facades\Storage;

class DokumenUpload extends Component
{
    use WithFileUploads;

    // File inputs
    public $file_surat_pengajuan;
    public $file_surat_penerimaan;
    public $file_laporan_kp;
    public $file_lampiran;

    public function getPengajuan()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (!$mahasiswa) {
            return null;
        }

        return PengajuanKP::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status_pengajuan', [
                'diajukan',
                'menunggu_konfirmasi_dosen',
                'disetujui_dosen',
                'diterima_admin',
                'revisi',
                'kp_berlangsung',
                'laporan_diupload',
                'selesai'
            ])
            ->latest()
            ->first();
    }

    public function unggah($jenis)
    {
        $pengajuan = $this->getPengajuan();

        if (!$pengajuan) {
            session()->flash('error', 'Silakan buat pengajuan KP terlebih dahulu sebelum mengunggah dokumen.');
            return;
        }

        $inputName = 'file_' . $jenis;

        $maxSizeMb = $this->getMaxUploadSize();
        $maxSizeKb = (int)($maxSizeMb * 1024);

        // Target-specific validation rules
        $mimes = 'pdf,doc,docx,jpg,png';
        if ($jenis === 'laporan_kp') {
            $mimes = 'pdf,doc,docx';
        }

        $this->validate([
            $inputName => 'required|file|mimes:' . $mimes . '|max:' . $maxSizeKb,
        ], [
            $inputName . '.required' => 'Pilih file terlebih dahulu.',
            $inputName . '.mimes' => 'Format file harus ' . str_replace(',', ', ', $mimes) . '.',
            $inputName . '.max' => 'Ukuran file maksimal ' . $maxSizeMb . 'MB.',
        ]);

        $uploadedFile = $this->$inputName;

        if (!$uploadedFile) {
            session()->flash('error', 'File tidak terdeteksi atau gagal diunggah ke server. Silakan coba pilih kembali file Anda.');
            return;
        }

        $originalName = $uploadedFile->getClientOriginalName();

        // Store file inside storage/app/public/dokumen-kp/
        $path = $uploadedFile->store('dokumen-kp', 'public');

        // Delete old file if exists
        $oldDokumen = DokumenKP::where('pengajuan_kp_id', $pengajuan->id)
            ->where('jenis_dokumen', $jenis)
            ->first();

        if ($oldDokumen && Storage::disk('public')->exists($oldDokumen->path_file)) {
            Storage::disk('public')->delete($oldDokumen->path_file);
        }

        // Update or create database record
        DokumenKP::updateOrCreate(
            [
                'pengajuan_kp_id' => $pengajuan->id,
                'jenis_dokumen' => $jenis,
            ],
            [
                'nama_file' => $originalName,
                'path_file' => $path,
                'status' => 'sudah_upload',
                'catatan' => null, // Clear comments on reupload
            ]
        );

        // Auto transition status if uploading Laporan
        if ($jenis === 'laporan_kp') {
            if ($pengajuan->status_pengajuan === 'kp_berlangsung' || $pengajuan->status_pengajuan === 'revisi') {
                $pengajuan->update([
                    'status_pengajuan' => 'laporan_diupload',
                ]);
                $pengajuan->addProgress('laporan_diupload', 'Laporan KP telah diupload oleh mahasiswa untuk direview.');
            }
        } else {
            $pengajuan->addProgress('dokumen_diupload', 'Mahasiswa mengupload dokumen: ' . str_replace('_', ' ', $jenis));
        }

        // Clear input
        $this->$inputName = null;

        session()->flash('message', 'Dokumen ' . str_replace('_', ' ', $jenis) . ' berhasil diunggah.');
    }

    public function download($id)
    {
        $doc = DokumenKP::findOrFail($id);

        // Ensure student owns this document
        if ($doc->pengajuan->mahasiswa_id !== auth()->user()->mahasiswa->id) {
            abort(403, 'Unauthorized.');
        }

        return Storage::disk('public')->download($doc->path_file, $doc->nama_file);
    }

    public function getMaxUploadSize()
    {
        $uploadMax = $this->parseSize(ini_get('upload_max_filesize'));
        $postMax = $this->parseSize(ini_get('post_max_size'));
        
        $validationMax = 5242880; // 5MB limit

        $minBytes = min($uploadMax ?: 5242880, $postMax ?: 8388608, $validationMax);

        return round($minBytes / 1024 / 1024, 1);
    }

    private function parseSize($size)
    {
        $size = trim($size ?? '');
        if (empty($size)) return 0;
        $unit = preg_replace('/[^bkmgtpe]/i', '', $size);
        $size = preg_replace('/[^0-9\.]/', '', $size);
        if ($unit) {
            return round($size * pow(1024, stripos('bkmgtpe', strtolower($unit[0]))));
        }
        return round($size);
    }

    public function render()
    {
        return view('livewire.mahasiswa.dokumen-upload', [
            'pengajuan' => $this->getPengajuan(),
            'maxSizeMb' => $this->getMaxUploadSize(),
        ])->layout('layouts.app');
    }
}
