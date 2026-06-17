<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PengajuanKP;
use App\Models\DokumenKP;

class PengajuanManager extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $filterPersetujuanDosen = '';

    public $selectedPengajuanId;
    public $isOpenDetails = false;

    // Reject Admin fields
    public $isOpenRejectModal = false;
    public $catatanTolak;

    protected $queryString = ['search', 'filterStatus', 'filterPersetujuanDosen'];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterPersetujuanDosen() { $this->resetPage(); }

    public function viewDetails($id)
    {
        $this->selectedPengajuanId = $id;
        $this->isOpenDetails = true;
    }

    public function closeDetails()
    {
        $this->isOpenDetails = false;
        $this->selectedPengajuanId = null;
    }

    public function acceptPengajuan($id)
    {
        $pengajuan = PengajuanKP::findOrFail($id);

        // Transition status to kp_berlangsung directly
        $pengajuan->update([
            'status_pengajuan' => 'kp_berlangsung',
        ]);

        $pengajuan->addProgress('diterima_admin', 'Pengajuan Kerja Praktik diverifikasi dan diterima oleh Admin Prodi. Kerja Praktik dimulai.');

        session()->flash('message', 'Pengajuan Kerja Praktik berhasil disetujui.');

        if ($this->selectedPengajuanId == $id) {
            $this->viewDetails($id);
        }
    }

    public function openRejectModal($id)
    {
        $this->selectedPengajuanId = $id;
        $this->catatanTolak = '';
        $this->isOpenRejectModal = true;
    }

    public function closeRejectModal()
    {
        $this->isOpenRejectModal = false;
        $this->catatanTolak = '';
    }

    public function rejectPengajuan()
    {
        $this->validate([
            'catatanTolak' => 'required|string|min:5',
        ]);

        $pengajuan = PengajuanKP::findOrFail($this->selectedPengajuanId);

        $pengajuan->update([
            'status_pengajuan' => 'ditolak_admin',
        ]);

        $pengajuan->addProgress('ditolak_admin', 'Pengajuan Kerja Praktik ditolak oleh Admin Prodi dengan catatan: ' . $this->catatanTolak);

        $this->closeRejectModal();
        session()->flash('message', 'Pengajuan Kerja Praktik berhasil ditolak.');

        if ($this->isOpenDetails) {
            $this->viewDetails($pengajuan->id);
        }
    }

    public function download($id)
    {
        $doc = DokumenKP::findOrFail($id);
        return \Storage::disk('public')->download($doc->path_file, $doc->nama_file);
    }

    public function render()
    {
        $query = PengajuanKP::with(['mahasiswa', 'dosen']);

        if ($this->search) {
            $query->whereHas('mahasiswa', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nim', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus) {
            $query->where('status_pengajuan', $this->filterStatus);
        }

        if ($this->filterPersetujuanDosen) {
            $query->where('status_persetujuan_dosen', $this->filterPersetujuanDosen);
        }

        $pengajuans = $query->latest()->paginate(10);

        $selectedPengajuan = null;
        if ($this->selectedPengajuanId) {
            $selectedPengajuan = PengajuanKP::with(['mahasiswa', 'dosen', 'dokumens', 'progres'])->find($this->selectedPengajuanId);
        }

        return view('livewire.admin.pengajuan-manager', [
            'pengajuans' => $pengajuans,
            'selectedPengajuan' => $selectedPengajuan,
        ])->layout('layouts.app');
    }
}
