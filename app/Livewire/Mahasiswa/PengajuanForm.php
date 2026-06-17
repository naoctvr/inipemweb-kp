<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use App\Models\PengajuanKP;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Carbon\Carbon;

class PengajuanForm extends Component
{
    public $pengajuanId;

    // Form fields
    public $judul_kp;
    public $nama_instansi;
    public $alamat_instansi;
    public $pembimbing_lapangan;
    public $kontak_pembimbing_lapangan;
    public $tanggal_mulai;
    public $tanggal_selesai;
    public $deskripsi_pekerjaan;
    public $dosen_id;

    public $hasActive = false;
    public $activePengajuan;

    public function mount()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $this->activePengajuan = PengajuanKP::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status_pengajuan', [
                'draft',
                'diajukan',
                'menunggu_konfirmasi_dosen',
                'disetujui_dosen',
                'diterima_admin',
                'revisi',
                'kp_berlangsung',
                'laporan_diupload',
            ])
            ->latest()
            ->first();

        if ($this->activePengajuan) {
            $this->hasActive = true;
            $this->pengajuanId = $this->activePengajuan->id;

            // If editable (draft, ditolak_dosen, revisi)
            if (in_array($this->activePengajuan->status_pengajuan, ['draft', 'ditolak_dosen', 'revisi'])) {
                $this->judul_kp = $this->activePengajuan->judul_kp;
                $this->nama_instansi = $this->activePengajuan->nama_instansi;
                $this->alamat_instansi = $this->activePengajuan->alamat_instansi;
                $this->pembimbing_lapangan = $this->activePengajuan->pembimbing_lapangan;
                $this->kontak_pembimbing_lapangan = $this->activePengajuan->kontak_pembimbing_lapangan;
                $this->tanggal_mulai = $this->activePengajuan->tanggal_mulai;
                $this->tanggal_selesai = $this->activePengajuan->tanggal_selesai;
                $this->deskripsi_pekerjaan = $this->activePengajuan->deskripsi_pekerjaan;
                $this->dosen_id = $this->activePengajuan->dosen_id;
            }
        }
    }

    public function save($submit = false)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        // Check if student is allowed to save/submit
        if ($this->hasActive && !in_array($this->activePengajuan->status_pengajuan, ['draft', 'ditolak_dosen', 'revisi'])) {
            session()->flash('error', 'Anda tidak dapat mengubah pengajuan yang sedang diproses.');
            return;
        }

        $rules = [
            'judul_kp' => 'required|string|max:255',
            'nama_instansi' => 'required|string|max:255',
            'alamat_instansi' => 'required|string',
            'pembimbing_lapangan' => 'required|string|max:255',
            'kontak_pembimbing_lapangan' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi_pekerjaan' => 'required|string',
            'dosen_id' => 'required|exists:dosens,id',
        ];

        $this->validate($rules);

        // Backend Lecturer Quota Check if submitting (changing to active status)
        if ($submit) {
            $dosen = Dosen::findOrFail($this->dosen_id);

            // If editing an existing active application and keeping the same lecturer, it's fine.
            // But if changing lecturer or if the current application is draft/rejection (inactive), we check quota.
            $isSameDosen = $this->activePengajuan && $this->activePengajuan->dosen_id == $this->dosen_id;
            $isAlreadyActive = $this->activePengajuan && in_array($this->activePengajuan->status_pengajuan, [
                'diajukan', 'menunggu_konfirmasi_dosen', 'disetujui_dosen', 'diterima_admin', 'revisi', 'kp_berlangsung', 'laporan_diupload'
            ]);

            // If it's a new lecturer or not already active, we must enforce the slot check
            if ((!$isSameDosen || !$isAlreadyActive) && $dosen->sisa_slot <= 0) {
                $this->addError('dosen_id', 'Kuota dosen pembimbing sudah penuh. Silakan pilih dosen lain.');
                return;
            }
        }

        $status = $submit ? 'menunggu_konfirmasi_dosen' : 'draft';
        $persetujuan = 'menunggu';

        if ($this->activePengajuan) {
            // Update
            $this->activePengajuan->update([
                'judul_kp' => $this->judul_kp,
                'nama_instansi' => $this->nama_instansi,
                'alamat_instansi' => $this->alamat_instansi,
                'pembimbing_lapangan' => $this->pembimbing_lapangan,
                'kontak_pembimbing_lapangan' => $this->kontak_pembimbing_lapangan,
                'tanggal_mulai' => $this->tanggal_mulai,
                'tanggal_selesai' => $this->tanggal_selesai,
                'deskripsi_pekerjaan' => $this->deskripsi_pekerjaan,
                'dosen_id' => $this->dosen_id,
                'status_pengajuan' => $status,
                'status_persetujuan_dosen' => $persetujuan,
            ]);

            $pengajuan = $this->activePengajuan;
            session()->flash('message', $submit ? 'Pengajuan KP berhasil dikirim ke dosen pembimbing.' : 'Draft pengajuan KP berhasil diperbarui.');
        } else {
            // Create
            $pengajuan = PengajuanKP::create([
                'mahasiswa_id' => $mahasiswa->id,
                'dosen_id' => $this->dosen_id,
                'judul_kp' => $this->judul_kp,
                'nama_instansi' => $this->nama_instansi,
                'alamat_instansi' => $this->alamat_instansi,
                'pembimbing_lapangan' => $this->pembimbing_lapangan,
                'kontak_pembimbing_lapangan' => $this->kontak_pembimbing_lapangan,
                'tanggal_mulai' => $this->tanggal_mulai,
                'tanggal_selesai' => $this->tanggal_selesai,
                'deskripsi_pekerjaan' => $this->deskripsi_pekerjaan,
                'status_pengajuan' => $status,
                'status_persetujuan_dosen' => $persetujuan,
            ]);

            session()->flash('message', $submit ? 'Pengajuan KP berhasil diajukan.' : 'Draft pengajuan KP berhasil disimpan.');
        }

        // Add progress step
        if ($submit) {
            $pengajuan->addProgress('diajukan', 'Pengajuan KP baru telah diajukan dan memilih dosen pembimbing ' . $pengajuan->dosen->nama);
        } else {
            $pengajuan->addProgress('draft', 'Draft pengajuan KP disimpan');
        }

        return redirect()->route('mahasiswa.dashboard');
    }

    public function render()
    {
        $dosens = Dosen::where('status', true)->get();

        return view('livewire.mahasiswa.pengajuan-form', [
            'dosens' => $dosens,
        ])->layout('layouts.app');
    }
}
