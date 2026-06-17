<div>
    @section('page_title', 'Kelola Data Dosen')

    <!-- Header Actions -->
    <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <!-- Search bar -->
        <div class="relative max-w-xs w-full">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-outline">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live="search" type="text" placeholder="Cari nama atau NIDN..." class="w-full pl-10 pr-4 py-2 bg-white border border-outline-variant rounded-lg text-sm font-body focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline-variant" />
        </div>

        <!-- Add Button -->
        <button wire:click="create" class="flex items-center justify-center gap-2 px-4 py-2 bg-primary hover:bg-primary/95 text-on-primary text-sm font-semibold rounded-lg transition-all shadow-md shadow-primary/10">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Tambah Dosen
        </button>
    </div>

    <!-- Data Table -->
    <div class="glass-card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Nama Dosen</th>
                        <th class="px-6 py-4">NIDN</th>
                        <th class="px-6 py-4">Bidang Keahlian</th>
                        <th class="px-6 py-4 text-center">Kuota Maks</th>
                        <th class="px-6 py-4 text-center">Aktif</th>
                        <th class="px-6 py-4 text-center">Sisa Slot</th>
                        <th class="px-6 py-4">Status Slot</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20 text-xs">
                    @forelse($dosens as $dosen)
                        @php
                            $activeCount = $dosen->kuota_bimbingan - $dosen->sisa_slot;
                            $slotStatus = $dosen->kuota_status;
                            $badges = [
                                'tersedia' => 'bg-tertiary-fixed/30 text-on-tertiary-fixed-variant border-tertiary-fixed/40',
                                'hampir_penuh' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'penuh' => 'bg-error-container text-error border-error-container/20'
                            ];
                            $badgeClass = $badges[$slotStatus] ?? 'bg-surface-container text-on-surface-variant';
                        @endphp
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-on-surface block">{{ $dosen->nama }}</span>
                                <span class="text-xs text-on-surface-variant">{{ $dosen->email }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-on-surface-variant">{{ $dosen->nidn }}</td>
                            <td class="px-6 py-4 text-on-surface-variant">{{ $dosen->bidang_keahlian }}</td>
                            <td class="px-6 py-4 font-bold text-on-surface text-center">{{ $dosen->kuota_bimbingan }}</td>
                            <td class="px-6 py-4 font-bold text-primary text-center">{{ $activeCount }}</td>
                            <td class="px-6 py-4 font-bold text-on-surface text-center">{{ $dosen->sisa_slot }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-0.5 text-[10px] font-bold rounded-full border capitalize {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $slotStatus) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="edit({{ $dosen->id }})" class="p-1.5 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition-colors flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <button wire:click="delete({{ $dosen->id }})" wire:confirm="Yakin ingin menghapus dosen ini?" class="p-1.5 text-error bg-error-container/30 hover:bg-error-container rounded-lg transition-colors flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-on-surface-variant font-medium">Data dosen tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-outline-variant/20">
            {{ $dosens->links() }}
        </div>
    </div>

    <!-- Form Modal (Edit / Create) -->
    @if($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="w-full max-w-lg bg-white border border-outline-variant/35 rounded-2xl shadow-xl overflow-hidden animate-zoom-in">
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/20">
                    <h3 class="text-sm font-headline font-bold text-primary">
                        {{ $dosenId ? 'Edit Data Dosen' : 'Tambah Dosen Baru' }}
                    </h3>
                    <button wire:click="closeModal" class="p-1 text-on-surface-variant hover:text-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form wire:submit.prevent="store" class="p-6 space-y-4 font-body">
                    <!-- Nama -->
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Dosen (beserta gelar)</label>
                        <input wire:model="nama" type="text" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('nama') ? 'border-error' : 'border-outline-variant' }}" />
                        @error('nama') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- NIDN & Email -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">NIDN / NIP</label>
                            <input wire:model="nidn" type="text" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('nidn') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('nidn') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email</label>
                            <input wire:model="email" type="email" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('email') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Nomor HP & Bidang Keahlian -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nomor HP</label>
                            <input wire:model="no_hp" type="text" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('no_hp') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('no_hp') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Bidang Keahlian</label>
                            <input wire:model="bidang_keahlian" type="text" placeholder="misal: Data Science" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('bidang_keahlian') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('bidang_keahlian') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Kuota Bimbingan & Status -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Kuota Bimbingan Maksimal</label>
                            <input wire:model="kuota_bimbingan" type="number" class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('kuota_bimbingan') ? 'border-error' : 'border-outline-variant' }}" />
                            @error('kuota_bimbingan') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Status Keaktifan</label>
                            <select wire:model="status" class="w-full px-3 py-2 bg-white border border-outline-variant rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                <option value="1">Aktif</option>
                                <option value="0">Non-Aktif</option>
                            </select>
                            @error('status') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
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

