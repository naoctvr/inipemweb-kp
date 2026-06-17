<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use App\Models\PengajuanKP;
use App\Models\ProgresKP;

class ProgressTimeline extends Component
{
    public $pengajuan;

    public function mount()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $this->pengajuan = PengajuanKP::where('mahasiswa_id', $mahasiswa->id)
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

    public function render()
    {
        $history = [];
        if ($this->pengajuan) {
            $history = ProgresKP::where('pengajuan_kp_id', $this->pengajuan->id)
                ->orderBy('tanggal', 'desc')
                ->get();
        }

        return view('livewire.mahasiswa.progress-timeline', [
            'history' => $history,
        ])->layout('layouts.app');
    }
}
