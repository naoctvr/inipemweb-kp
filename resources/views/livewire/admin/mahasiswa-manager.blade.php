<div>
    @section('page_title', 'Kelola Data Mahasiswa')

    <!-- Header Actions -->
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <!-- Search bar -->
        <div class="relative max-w-xs w-full">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-outline">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live="search" type="text" placeholder="Cari nama atau NIM..." class="w-full pl-10 pr-4 py-2 bg-white border border-outline-variant rounded-lg text-sm font-body focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline-variant" />
        </div>

        <!-- Add Button -->
        <button wire:click="create" class="flex items-center justify-center gap-2 px-4 py-2 bg-primary hover:bg-primary/95 text-on-primary text-sm font-semibold rounded-lg transition-all shadow-md shadow-primary/10">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Tambah Mahasiswa
        </button>
    </div>

    <!-- Data Table -->
    <div class="glass-card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">NIM</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Program Studi</th>
                        <th class="px-6 py-4">Angkatan</th>
                        <th class="px-6 py-4">Nomor HP</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20 text-xs">
                    @forelse($mahasiswas as $mhs)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-bold text-on-surface">{{ $mhs->nama }}</td>
                            <td class="px-6 py-4 font-mono text-on-surface-variant">{{ $mhs->nim }}</td>
                            <td class="px-6 py-4 text-on-surface-variant">{{ $mhs->email }}</td>
                            <td class="px-6 py-4 text-on-surface-variant">{{ $mhs->program_studi }}</td>
                            <td class="px-6 py-4 text-on-surface-variant">{{ $mhs->angkatan }}</td>
                            <td class="px-6 py-4 text-on-surface-variant">{{ $mhs->no_hp }}</td>
                            <td class="px-6 py-4">
                                @if($mhs->status_aktif)
                                    <span class="inline-flex px-2.5 py-0.5 text-[10px] font-bold uppercase bg-tertiary-fixed/30 text-on-tertiary-fixed-variant rounded-full">Aktif</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 text-[10px] font-bold uppercase bg-error-container text-error rounded-full">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="edit({{ $mhs->id }})" class="p-1.5 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition-colors flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <button wire:click="delete({{ $mhs->id }})" wire:confirm="Yakin ingin menghapus mahasiswa ini?" class="p-1.5 text-error bg-error-container/30 hover:bg-error-container rounded-lg transition-colors flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-on-surface-variant font-medium">Data mahasiswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-outline-variant/20">
            {{ $mahasiswas->links() }}
        </div>
    </div>

    <!-- Form Modal (Edit / Create) -->
    @if($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="w-full max-w-lg bg-white border border-outline-variant/35 rounded-2xl shadow-xl overflow-hidden animate-zoom-in">
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/20">
                    <h3 class="text-sm font-headline font-bold text-primary">
                        {{ $mahasiswaId ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' }}
                    </h3>
                    <button wire:click="closeModal" class="p-1 text-on-surface-variant hover:text-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form wire:submit.prevent="store" class="p-6 space-y-4 font-body">
                    <!-- Nama -->
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap</label>
                        <input wire:model="nama" type="text" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('nama') ? 'border-error' : 'border-outline-variant' }}" />
                        @error('nama') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- NIM & Email -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">NIM</label>
                            <input wire:model="nim" type="text" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('nim') ? 'border-error' : 'border-outline-variant' }}" />
                            <span class="text-[10px] text-on-surface-variant/70 mt-1 block">Format NIM: H1D0 + 2 digit angkatan + 3 digit nomor urut. Contoh: H1D024115.</span>
                            @error('nim') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email</label>
                            <input wire:model="email" type="email" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('email') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Prodi & Angkatan -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Program Studi</label>
                            <input wire:model="program_studi" type="text" placeholder="misal: Informatika" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('program_studi') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('program_studi') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Angkatan</label>
                            <input wire:model="angkatan" type="text" placeholder="misal: 2023" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('angkatan') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('angkatan') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Nomor HP & Status Aktif -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nomor HP</label>
                            <input wire:model="no_hp" type="text" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('no_hp') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('no_hp') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Status Keaktifan</label>
                            <select wire:model="status_aktif" class="w-full px-3 py-2 bg-white border border-outline-variant rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                <option value="1">Aktif</option>
                                <option value="0">Non-Aktif</option>
                            </select>
                            @error('status_aktif') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline-variant/20">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 border border-outline-variant text-on-surface-variant hover:bg-surface-container text-sm font-semibold rounded-lg transition-all">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary/95 text-on-primary text-sm font-semibold rounded-lg transition-all shadow-md shadow-primary/10">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

