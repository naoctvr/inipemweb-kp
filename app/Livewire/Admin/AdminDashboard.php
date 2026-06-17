<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\PengajuanKP;

class AdminDashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_mahasiswa' => Mahasiswa::count(),
            'total_dosen' => Dosen::count(),
            'total_pengajuan' => PengajuanKP::count(),
            'menunggu_dosen' => PengajuanKP::where('status_pengajuan', 'menunggu_konfirmasi_dosen')->count(),
            'menunggu_admin' => PengajuanKP::where('status_pengajuan', 'disetujui_dosen')->count(),
            'diterima_admin' => PengajuanKP::where('status_pengajuan', 'diterima_admin')->count(),
            'selesai' => PengajuanKP::where('status_pengajuan', 'selesai')->count(),
        ];

        $recentPengajuans = PengajuanKP::with(['mahasiswa', 'dosen'])
            ->latest()
            ->limit(5)
            ->get();

        // All lecturers to display quota
        $allDosens = Dosen::all();

        // Lecturers who are full or near full (sisa_slot <= 1)
        $criticalDosens = $allDosens->filter(function ($dosen) {
            return $dosen->sisa_slot <= 1;
        });

        // Compute counts of each key status group for the bar graph
        $graphData = [
            'Draft' => PengajuanKP::where('status_pengajuan', 'draft')->count(),
            'Diajukan' => PengajuanKP::whereIn('status_pengajuan', ['diajukan', 'menunggu_konfirmasi_dosen'])->count(),
            'Disetujui Dosen' => PengajuanKP::where('status_pengajuan', 'disetujui_dosen')->count(),
            'Ditolak' => PengajuanKP::whereIn('status_pengajuan', ['ditolak_dosen', 'ditolak_admin'])->count(),
            'Aktif KP' => PengajuanKP::whereIn('status_pengajuan', ['kp_berlangsung', 'laporan_diupload'])->count(),
            'Selesai' => PengajuanKP::where('status_pengajuan', 'selesai')->count(),
        ];

        $maxCount = max(array_values($graphData));
        if ($maxCount === 0) {
            $maxCount = 1;
        }

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'recentPengajuans' => $recentPengajuans,
            'criticalDosens' => $criticalDosens,
            'allDosens' => $allDosens,
            'graphData' => $graphData,
            'maxCount' => $maxCount,
        ])->layout('layouts.app');
    }
}
