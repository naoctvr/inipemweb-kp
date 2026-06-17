<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DosenManager extends Component
{
    use WithPagination;

    public $search = '';
    public $isOpen = false;

    // Form fields
    public $dosenId;
    public $nama;
    public $nidn;
    public $email;
    public $no_hp;
    public $bidang_keahlian;
    public $status = true;
    public $kuota_bimbingan = 5;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->isOpen = true;
        $this->resetValidation();
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->dosenId = null;
        $this->nama = '';
        $this->nidn = '';
        $this->email = '';
        $this->no_hp = '';
        $this->bidang_keahlian = '';
        $this->status = true;
        $this->kuota_bimbingan = 5;
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function store()
    {
        $rules = [
            'nama' => 'required|string|max:255',
            'nidn' => [
                'required',
                'string',
                'max:50',
                Rule::unique('dosens', 'nidn')->ignore($this->dosenId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->dosenId ? Dosen::find($this->dosenId)->user_id : null),
            ],
            'no_hp' => 'required|string|max:20',
            'bidang_keahlian' => 'required|string|max:255',
            'status' => 'required|boolean',
            'kuota_bimbingan' => 'required|integer|min:1|max:50',
        ];

        $this->validate($rules);

        if ($this->dosenId) {
            // Edit mode
            $dosen = Dosen::findOrFail($this->dosenId);
            $user = $dosen->user;

            $user->update([
                'name' => $this->nama,
                'email' => $this->email,
            ]);

            $dosen->update([
                'nama' => $this->nama,
                'nidn' => $this->nidn,
                'email' => $this->email,
                'no_hp' => $this->no_hp,
                'bidang_keahlian' => $this->bidang_keahlian,
                'status' => $this->status,
                'kuota_bimbingan' => $this->kuota_bimbingan,
            ]);

            session()->flash('message', 'Data Dosen berhasil diperbarui.');
        } else {
            // Create mode
            $user = User::create([
                'name' => $this->nama,
                'email' => $this->email,
                'password' => Hash::make($this->nidn), // Default password is NIDN
                'role' => 'dosen',
            ]);

            Dosen::create([
                'user_id' => $user->id,
                'nama' => $this->nama,
                'nidn' => $this->nidn,
                'email' => $this->email,
                'no_hp' => $this->no_hp,
                'bidang_keahlian' => $this->bidang_keahlian,
                'status' => $this->status,
                'kuota_bimbingan' => $this->kuota_bimbingan,
            ]);

            session()->flash('message', 'Dosen dan akun user berhasil dibuat.');
        }

        $this->closeModal();
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);
        $this->dosenId = $id;
        $this->nama = $dosen->nama;
        $this->nidn = $dosen->nidn;
        $this->email = $dosen->email;
        $this->no_hp = $dosen->no_hp;
        $this->bidang_keahlian = $dosen->bidang_keahlian;
        $this->status = (bool) $dosen->status;
        $this->kuota_bimbingan = $dosen->kuota_bimbingan;

        $this->openModal();
    }

    public function delete($id)
    {
        $dosen = Dosen::findOrFail($id);
        // Deleting user cascades deletion to Dosen
        $dosen->user->delete();

        session()->flash('message', 'Dosen berhasil dihapus.');
    }

    public function render()
    {
        $dosens = Dosen::where('nama', 'like', '%' . $this->search . '%')
            ->orWhere('nidn', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.dosen-manager', [
            'dosens' => $dosens,
        ])->layout('layouts.app');
    }
}
