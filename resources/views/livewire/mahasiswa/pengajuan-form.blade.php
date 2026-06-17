<div>
    @section('page_title', 'Form Pengajuan Kerja Praktik (KP)')

    @if($hasActive && !in_array($activePengajuan->status_pengajuan, ['draft', 'ditolak_dosen', 'revisi']))
        <!-- Locked Mode (Already submitted and waiting verification) -->
        <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm max-w-2xl mx-auto text-center space-y-6">
            <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center mx-auto border border-amber-100">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <div class="space-y-2">
                <h3 class="text-lg font-bold text-slate-800">Pengajuan Anda Sedang Diproses</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto">
                    Anda sudah memiliki pengajuan KP aktif dengan status <strong class="text-indigo-600 capitalize">{{ str_replace('_', ' ', $activePengajuan->status_pengajuan) }}</strong>. Form dinonaktifkan sementara hingga ada aksi dari Dosen Pembimbing atau Admin.
                </p>
            </div>
            <div>
                <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    @else
        <!-- Editable Mode -->
        <div class="max-w-3xl mx-auto bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Lengkapi Data Pengajuan KP</h3>
                @if($activePengajuan)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-100 capitalize">
                        Mode Edit: {{ str_replace('_', ' ', $activePengajuan->status_pengajuan) }}
                    </span>
                @endif
            </div>

            <form class="p-6 space-y-6">
                <!-- Judul KP -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Judul Kerja Praktik</label>
                    <input wire:model="judul_kp" type="text" placeholder="misal: Rancang Bangun Sistem Informasi Penggajian berbasis Web" class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('judul_kp') ? 'border-rose-300' : 'border-slate-200' }}" />
                    @error('judul_kp') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Instansi & Alamat -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Nama Perusahaan / Instansi</label>
                        <input wire:model="nama_instansi" type="text" placeholder="misal: PT. Teknologi Bangsa" class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('nama_instansi') ? 'border-rose-300' : 'border-slate-200' }}" />
                        @error('nama_instansi') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Alamat Instansi</label>
                        <textarea wire:model="alamat_instansi" rows="2" placeholder="Alamat lengkap instansi..." class="w-full px-3.5 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('alamat_instansi') ? 'border-rose-300' : 'border-slate-200' }}"></textarea>
                        @error('alamat_instansi') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Pembimbing Lapangan & Kontak -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Pembimbing Lapangan (Instansi)</label>
                        <input wire:model="pembimbing_lapangan" type="text" placeholder="Nama pembimbing lapangan..." class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('pembimbing_lapangan') ? 'border-rose-300' : 'border-slate-200' }}" />
                        @error('pembimbing_lapangan') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Kontak Pembimbing Lapangan</label>
                        <input wire:model="kontak_pembimbing_lapangan" type="text" placeholder="No HP/Email pembimbing lapangan..." class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('kontak_pembimbing_lapangan') ? 'border-rose-300' : 'border-slate-200' }}" />
                        @error('kontak_pembimbing_lapangan') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Periode Tanggal -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Tanggal Mulai KP</label>
                        <input wire:model="tanggal_mulai" type="date" class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('tanggal_mulai') ? 'border-rose-300' : 'border-slate-200' }}" />
                        @error('tanggal_mulai') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Tanggal Selesai KP</label>
                        <input wire:model="tanggal_selesai" type="date" class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('tanggal_selesai') ? 'border-rose-300' : 'border-slate-200' }}" />
                        @error('tanggal_selesai') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Deskripsi Pekerjaan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Deskripsi Pekerjaan / Jobdesk</label>
                    <textarea wire:model="deskripsi_pekerjaan" rows="3" placeholder="Tulis rincian tugas/pekerjaan yang akan dilakukan selama KP..." class="w-full px-3.5 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('deskripsi_pekerjaan') ? 'border-rose-300' : 'border-slate-200' }}"></textarea>
                    @error('deskripsi_pekerjaan') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Pilih Dosen Pembimbing (Wajib wire:model.live) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Dosen Pembimbing Akademik</label>
                    <select wire:model.live="dosen_id" class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all {{ $errors->has('dosen_id') ? 'border-rose-300' : 'border-slate-200' }}">
                        <option value="">-- Pilih Dosen Pembimbing --</option>
                        @foreach($dosens as $dsn)
                            @php
                                $sisa = $dsn->sisa_slot;
                                $isFull = $sisa <= 0;
                            @endphp
                            <option value="{{ $dsn->id }}" {{ $isFull ? 'disabled' : '' }}>
                                {{ $dsn->nama }} (Sisa Slot: {{ $sisa }} / {{ $dsn->kuota_bimbingan }}) {{ $isFull ? '[PENUH]' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id') <span class="text-xs text-rose-600 mt-1 block font-bold">{{ $message }}</span> @enderror

                    <!-- Dynamic Slot Warning Panel -->
                    @if($dosen_id)
                        @php
                            $selectedDsn = $dosens->firstWhere('id', $dosen_id);
                        @endphp
                        @if($selectedDsn)
                            <div class="mt-3 p-3.5 rounded-xl text-xs flex items-center justify-between border
                                {{ $selectedDsn->sisa_slot == 0 ? 'bg-rose-50 border-rose-100 text-rose-800' : ($selectedDsn->sisa_slot == 1 ? 'bg-amber-50 border-amber-100 text-amber-800' : 'bg-emerald-50 border-emerald-100 text-emerald-800') }}">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>
                                        Dosen: <strong>{{ $selectedDsn->nama }}</strong> • Bidang Keahlian: <strong>{{ $selectedDsn->bidang_keahlian }}</strong>
                                    </span>
                                </div>
                                <span class="font-bold">
                                    Sisa Slot: {{ $selectedDsn->sisa_slot }}
                                </span>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Form Buttons -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="px-4 py-2.5 border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold rounded-xl transition-all">
                        Batal
                    </a>
                    <!-- Save Draft -->
                    <button type="button" wire:click="save(false)" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition-all">
                        Simpan Draft
                    </button>
                    <!-- Submit -->
                    <button type="button" wire:click="save(true)" wire:confirm="Kirim pengajuan KP? Setelah dikirim, Anda tidak dapat mengedit data ini sampai diproses." class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all shadow-md shadow-indigo-900/10">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
