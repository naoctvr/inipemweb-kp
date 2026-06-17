<div>
    @section('page_title', 'Kelola Pengajuan & Progres KP')

    <!-- Filters and Searches -->
    <div class="glass-card p-4 mb-6 flex flex-col gap-4 md:flex-row md:items-center">
        <!-- Search bar -->
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-outline">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </span>
            <input wire:model.live="search" type="text" placeholder="Cari mahasiswa..." class="w-full pl-10 pr-4 py-2 bg-white border border-outline-variant rounded-lg text-sm font-body focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-outline-variant" />
        </div>

        <!-- Filter Status Pengajuan -->
        <div class="w-full md:w-48">
            <select wire:model.live="filterStatus" class="w-full px-3 py-2 bg-white border border-outline-variant rounded-lg text-sm font-body focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                <option value="">-- Semua Status --</option>
                <option value="draft">Draft</option>
                <option value="diajukan">Diajukan</option>
                <option value="menunggu_konfirmasi_dosen">Menunggu Dosen</option>
                <option value="disetujui_dosen">Disetujui Dosen</option>
                <option value="ditolak_dosen">Ditolak Dosen</option>
                <option value="diterima_admin">Diterima Admin</option>
                <option value="ditolak_admin">Ditolak Admin</option>
                <option value="revisi">Revisi</option>
                <option value="kp_berlangsung">KP Berlangsung</option>
                <option value="laporan_diupload">Laporan Diupload</option>
                <option value="dibatalkan">Dibatalkan</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <!-- Filter Persetujuan Dosen -->
        <div class="w-full md:w-48">
            <select wire:model.live="filterPersetujuanDosen" class="w-full px-3 py-2 bg-white border border-outline-variant rounded-lg text-sm font-body focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                <option value="">-- Persetujuan Dosen --</option>
                <option value="menunggu">Menunggu</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </div>
    </div>

    <!-- Data Table -->
    <div class="glass-card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Mahasiswa</th>
                        <th class="px-6 py-4">Judul KP</th>
                        <th class="px-6 py-4">Dosen Pembimbing</th>
                        <th class="px-6 py-4">Persetujuan Dosen</th>
                        <th class="px-6 py-4">Status Pengajuan</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20 text-xs">
                    @forelse($pengajuans as $item)
                        @php
                            $badges = [
                                'draft' => 'bg-surface-container-high text-on-surface-variant',
                                'diajukan' => 'bg-secondary-container/20 text-[#0060ac]',
                                'menunggu_konfirmasi_dosen' => 'bg-error-container text-on-error-container',
                                'disetujui_dosen' => 'bg-tertiary-fixed/30 text-on-tertiary-fixed-variant',
                                'ditolak_dosen' => 'bg-error-container text-error',
                                'diterima_admin' => 'bg-tertiary-fixed/40 text-on-tertiary-fixed-variant',
                                'ditolak_admin' => 'bg-error-container text-error',
                                'revisi' => 'bg-error-container text-error',
                                'kp_berlangsung' => 'bg-primary-container/20 text-primary',
                                'laporan_diupload' => 'bg-secondary-container/20 text-[#0060ac]',
                                'dibatalkan' => 'bg-surface-dim text-outline',
                                'selesai' => 'bg-primary text-on-primary',
                            ];
                            $badgeClass = $badges[$item->status_pengajuan] ?? 'bg-surface-container text-on-surface-variant';

                            $dosenBadges = [
                                'menunggu' => 'text-error bg-error-container',
                                'disetujui' => 'text-on-tertiary-fixed-variant bg-tertiary-fixed/30',
                                'ditolak' => 'text-error bg-error-container'
                            ];
                            $dosenClass = $dosenBadges[$item->status_persetujuan_dosen] ?? 'text-on-surface-variant bg-surface-container';
                        @endphp
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-on-surface block">{{ $item->mahasiswa->nama }}</span>
                                <span class="text-[10px] text-on-surface-variant font-mono">NIM: {{ $item->mahasiswa->nim }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-on-surface font-semibold truncate max-w-[200px]">{{ $item->judul_kp }}</p>
                                <span class="text-[10px] text-secondary font-semibold">di {{ $item->nama_instansi }}</span>
                            </td>
                            <td class="px-6 py-4 text-on-surface-variant font-semibold">{{ $item->dosen->nama }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold capitalize {{ $dosenClass }}">
                                    {{ $item->status_persetujuan_dosen }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold capitalize border {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $item->status_pengajuan) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button wire:click="viewDetails({{ $item->id }})" class="px-3 py-1.5 bg-primary text-on-primary hover:bg-primary/95 text-[11px] font-bold rounded-lg transition-all">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-on-surface-variant font-medium">Data pengajuan KP tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-outline-variant/20">
            {{ $pengajuans->links() }}
        </div>
    </div>

    <!-- Details Sidebar Modal -->
    @if($isOpenDetails && $selectedPengajuan)
        <div class="fixed inset-0 z-50 flex items-center justify-end bg-slate-900/60 backdrop-blur-sm">
            <div class="w-full max-w-xl h-full bg-white shadow-2xl flex flex-col border-l border-outline-variant/35 animate-slide-left">
                <!-- Header -->
                <div class="px-6 py-4 bg-surface-container-low border-b border-outline-variant/20 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-headline font-bold text-primary">Detail Pengajuan KP</h3>
                        <p class="text-[11px] text-on-surface-variant">Mahasiswa: {{ $selectedPengajuan->mahasiswa->nama }} ({{ $selectedPengajuan->mahasiswa->nim }})</p>
                    </div>
                    <button wire:click="closeDetails" class="p-1 text-on-surface-variant hover:text-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Content Area -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6 font-body">
                    <!-- Title/Topic -->
                    <div>
                        <span class="text-[9px] font-bold text-on-surface-variant uppercase tracking-wider block">Topik Kerja Praktik</span>
                        <h4 class="text-sm font-bold text-on-surface mt-1">{{ $selectedPengajuan->judul_kp }}</h4>
                        <p class="text-xs text-primary font-semibold mt-0.5">di {{ $selectedPengajuan->nama_instansi }}</p>
                        <p class="text-xs text-on-surface-variant mt-1">{{ $selectedPengajuan->alamat_instansi }}</p>
                    </div>

                    <!-- Meta details -->
                    <div class="grid grid-cols-2 gap-4 py-4 border-t border-b border-outline-variant/10 text-xs">
                        <div>
                            <span class="text-on-surface-variant block mb-1">Dosen Pembimbing</span>
                            <span class="font-bold text-on-surface">{{ $selectedPengajuan->dosen->nama }}</span>
                        </div>
                        <div>
                            <span class="text-on-surface-variant block mb-1">Persetujuan Dosen</span>
                            <span class="font-bold capitalize text-on-surface">{{ $selectedPengajuan->status_persetujuan_dosen }}</span>
                        </div>
                        <div>
                            <span class="text-on-surface-variant block mb-1">Pembimbing Lapangan</span>
                            <span class="font-bold text-on-surface">{{ $selectedPengajuan->pembimbing_lapangan }} ({{ $selectedPengajuan->kontak_pembimbing_lapangan }})</span>
                        </div>
                        <div>
                            <span class="text-on-surface-variant block mb-1">Periode Pelaksanaan</span>
                            <span class="font-bold text-on-surface">
                                {{ \Carbon\Carbon::parse($selectedPengajuan->tanggal_mulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($selectedPengajuan->tanggal_selesai)->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <!-- Jobdesk Description -->
                    <div class="p-4 bg-surface-container-lowest border border-outline-variant/20 rounded-xl">
                        <span class="text-[9px] font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Rincian Pekerjaan</span>
                        <p class="text-xs text-on-surface leading-relaxed whitespace-pre-line">{{ $selectedPengajuan->deskripsi_pekerjaan }}</p>
                    </div>

                    <!-- Uploaded Documents -->
                    <div class="space-y-2">
                        <span class="text-[9px] font-bold text-on-surface-variant uppercase tracking-wider block">Berkas Terlampir</span>
                        @php
                            $docLabels = [
                                'surat_pengajuan' => 'Surat Pengajuan',
                                'surat_penerimaan' => 'Surat Penerimaan',
                                'laporan_kp' => 'Laporan KP',
                                'lampiran' => 'Lampiran',
                            ];
                        @endphp
                        @foreach($docLabels as $type => $label)
                            @php
                                $d = $selectedPengajuan->dokumens->firstWhere('jenis_dokumen', $type);
                            @endphp
                            <div class="p-3 bg-surface-container-lowest rounded-xl border border-outline-variant/20 flex items-center justify-between text-xs">
                                <div class="min-w-0">
                                    <span class="font-bold text-on-surface block">{{ $label }}</span>
                                    <span class="text-[10px] text-on-surface-variant font-mono truncate block">{{ $d ? $d->nama_file : 'Belum diupload' }}</span>
                                </div>
                                @if($d)
                                    <button wire:click="download({{ $d->id }})" class="p-1 text-primary hover:bg-primary-container/10 border border-outline-variant/30 rounded shadow-sm shrink-0 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">download</span>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Progress timeline -->
                    <div class="space-y-4">
                        <span class="text-[9px] font-bold text-on-surface-variant uppercase tracking-wider block">Log Progres Monitoring</span>
                        <div class="relative pl-6 border-l border-outline-variant/30 space-y-4">
                            @foreach($selectedPengajuan->progres as $p)
                                <div class="relative text-xs">
                                    <div class="absolute -left-[29px] top-0.5 w-3 h-3 rounded-full bg-primary border border-white"></div>
                                    <div class="flex items-center justify-between font-bold text-on-surface">
                                        <span class="capitalize">{{ str_replace('_', ' ', $p->tahap) }}</span>
                                        <span class="text-[9px] font-mono text-on-surface-variant">{{ $p->tanggal->format('d M H:i') }}</span>
                                    </div>
                                    <p class="text-on-surface-variant mt-0.5 leading-snug">{{ $p->deskripsi }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Footer (Admin Actions: Terima/Tolak) -->
                <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant/20 flex items-center justify-end gap-3">
                    @if($selectedPengajuan->status_pengajuan === 'disetujui_dosen')
                        <button wire:click="openRejectModal({{ $selectedPengajuan->id }})" class="px-4 py-2 border border-error text-error hover:bg-error-container/20 text-xs font-semibold rounded-lg transition-all">
                            Tolak Pengajuan
                        </button>
                        <button wire:click="acceptPengajuan({{ $selectedPengajuan->id }})" class="px-4 py-2 bg-primary hover:bg-primary/95 text-on-primary text-xs font-semibold rounded-lg transition-all shadow-md shadow-primary/10">
                            Verifikasi & Terima KP
                        </button>
                    @else
                        <span class="text-xs text-on-surface-variant italic">Verifikasi Admin hanya aktif jika Dosen Pembimbing telah menyetujui pengajuan.</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Admin Reject Modal with notes -->
    @if($isOpenRejectModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="w-full max-w-md bg-white border border-outline-variant/35 rounded-2xl shadow-xl overflow-hidden animate-zoom-in">
                <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/20">
                    <h3 class="text-xs font-headline font-bold text-primary uppercase tracking-wider">Tolak Pengajuan KP (Oleh Admin)</h3>
                    <button wire:click="closeRejectModal" class="p-1 text-on-surface-variant hover:text-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit.prevent="rejectPengajuan" class="p-6 space-y-4 font-body">
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Catatan Penolakan (Wajib)</label>
                        <textarea wire:model="catatanTolak" rows="3" placeholder="Sebutkan alasan penolakan berkas atau usulan..." class="w-full px-3.5 py-2 bg-white border rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all {{ $errors->has('catatanTolak') ? 'border-error' : 'border-outline-variant' }}"></textarea>
                        @error('catatanTolak') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline-variant/20">
                        <button type="button" wire:click="closeRejectModal" class="px-4 py-2 border border-outline-variant text-on-surface-variant hover:bg-surface-container text-sm font-semibold rounded-lg transition-all">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-error text-white hover:bg-error/90 text-sm font-semibold rounded-lg transition-all shadow-md">
                            Tolak Berkas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

