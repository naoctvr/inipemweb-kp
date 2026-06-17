<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use App\Models\KomentarBimbingan;

class KomentarPanel extends Component
{
    public $pengajuanId;

    protected $listeners = ['commentAdded' => '$refresh', 'refreshComments' => '$refresh'];

    public function render()
    {
        $comments = KomentarBimbingan::with('dosen')
            ->where('pengajuan_kp_id', $this->pengajuanId)
            ->latest()
            ->get();

        return view('livewire.mahasiswa.komentar-panel', [
            'comments' => $comments,
        ]);
    }
}
