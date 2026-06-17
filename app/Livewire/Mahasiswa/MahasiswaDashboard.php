<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\PengajuanKP;
use App\Models\KomentarBimbingan;

class MahasiswaDashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $mahasiswa = $user->mahasiswa;

        // Get student's latest application
        $pengajuan = PengajuanKP::with(['dosen', 'dokumens'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->first();

        $recentComments = [];
        if ($pengajuan) {
            $recentComments = KomentarBimbingan::with('dosen')
                ->where('pengajuan_kp_id', $pengajuan->id)
                ->latest()
                ->limit(3)
                ->get();
        }

        return view('livewire.mahasiswa.mahasiswa-dashboard', [
            'mahasiswa' => $mahasiswa,
            'pengajuan' => $pengajuan,
            'recentComments' => $recentComments,
        ])->layout('layouts.app');
    }
}
