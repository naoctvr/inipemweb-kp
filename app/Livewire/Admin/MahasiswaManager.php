<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaManager extends Component
{
    use WithPagination;

    public $search = '';
    public $isOpen = false;

    // Form fields
    public $mahasiswaId;
    public $nama;
    public $nim;
    public $email;
    public $program_studi;
    public $angkatan;
    public $no_hp;
    public $status_aktif = true;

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
        $this->mahasiswaId = null;
        $this->nama = '';
        $this->nim = '';
        $this->email = '';
        $this->program_studi = '';
        $this->angkatan = '';
        $this->no_hp = '';
        $this->status_aktif = true;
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
            'nim' => [
                'required',
                'string',
                'regex:/^H1D0[0-9]{2}[0-9]{3}$/',
                Rule::unique('mahasiswas', 'nim')->ignore($this->mahasiswaId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->mahasiswaId ? Mahasiswa::find($this->mahasiswaId)->user_id : null),
            ],
            'program_studi' => 'required|string|max:100',
            'angkatan' => 'required|string|max:4',
            'no_hp' => 'required|string|max:20',
            'status_aktif' => 'required|boolean',
        ];

        $messages = [
            'nim.regex' => 'NIM harus diawali H1D0, diikuti 2 digit angkatan dan 3 digit nomor urut. Contoh: H1D024115.',
        ];

        $this->validate($rules, $messages);

        if ($this->mahasiswaId) {
            // Edit mode
            $mahasiswa = Mahasiswa::findOrFail($this->mahasiswaId);
            $user = $mahasiswa->user;

            $user->update([
                'name' => $this->nama,
                'email' => $this->email,
            ]);

            $mahasiswa->update([
                'nim' => $this->nim,
                'nama' => $this->nama,
                'email' => $this->email,
                'program_studi' => $this->program_studi,
                'angkatan' => $this->angkatan,
                'no_hp' => $this->no_hp,
                'status_aktif' => $this->status_aktif,
            ]);

            session()->flash('message', 'Data Mahasiswa berhasil diperbarui.');
        } else {
            // Create mode
            $user = User::create([
                'name' => $this->nama,
                'email' => $this->email,
                'password' => Hash::make($this->nim), // Default password is NIM
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $this->nim,
                'nama' => $this->nama,
                'email' => $this->email,
                'program_studi' => $this->program_studi,
                'angkatan' => $this->angkatan,
                'no_hp' => $this->no_hp,
                'status_aktif' => $this->status_aktif,
            ]);

            session()->flash('message', 'Mahasiswa dan akun user berhasil dibuat.');
        }

        $this->closeModal();
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $this->mahasiswaId = $id;
        $this->nama = $mahasiswa->nama;
        $this->nim = $mahasiswa->nim;
        $this->email = $mahasiswa->email;
        $this->program_studi = $mahasiswa->program_studi;
        $this->angkatan = $mahasiswa->angkatan;
        $this->no_hp = $mahasiswa->no_hp;
        $this->status_aktif = (bool) $mahasiswa->status_aktif;

        $this->openModal();
    }

    public function delete($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        // Deleting user cascades deletion to Mahasiswa via DB cascade
        $mahasiswa->user->delete();

        session()->flash('message', 'Mahasiswa berhasil dihapus.');
    }

    public function render()
    {
        $mahasiswas = Mahasiswa::where('nama', 'like', '%' . $this->search . '%')
            ->orWhere('nim', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.mahasiswa-manager', [
            'mahasiswas' => $mahasiswas,
        ])->layout('layouts.app');
    }
}
