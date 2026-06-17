<div>
    @section('page_title', 'Dashboard Mahasiswa')

    <!-- Student Profile & Status Header -->
    <div class="mb-8 p-6 bg-gradient-to-r from-[#00236f] to-[#1e3a8a] rounded-3xl text-white shadow-lg shadow-primary/20 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-48 h-48 bg-white/5 rounded-full blur-2xl"></div>
        <div class="absolute -right-4 -bottom-16 w-64 h-64 bg-secondary-container/10 rounded-full blur-2xl"></div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div>
                <p class="text-on-primary-container/80 text-xs font-semibold tracking-wider uppercase mb-1">Selamat Datang,</p>
                <h2 class="text-2xl font-headline font-bold tracking-tight mb-2">{{ $mahasiswa->nama }}</h2>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-[#d4e3ff]">
                    <span class="flex items-center gap-1.5"><strong class="text-white">NIM:</strong> {{ $mahasiswa->nim }}</span>
                    <span class="flex items-center gap-1.5"><strong class="text-white">Prodi:</strong> {{ $mahasiswa->program_studi }}</span>
                    <span class="flex items-center gap-1.5"><strong class="text-white">Angkatan:</strong> {{ $mahasiswa->angkatan }}</span>
                </div>
            </div>

            @if(!$pengajuan)
                <a href="{{ route('mahasiswa.pengajuan') }}" class="px-6 py-3 bg-white text-primary hover:bg-primary-container/20 hover:text-white font-bold rounded-2xl shadow-lg transition-all flex items-center gap-2 self-start md:self-auto shrink-0">
                    <span class="material-symbols-outlined">add</span>
                    Ajukan Kerja Praktik (KP)
                </a>
            @endif
        </div>
    </div>

    @if($pengajuan)
        <!-- Dashboard Grid with active application details -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Left 2 Columns: Application Summary & Progress -->
            <div class="space-y-8 lg:col-span-2">
                <!-- KP Application Info -->
                <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-start justify-between gap-4 mb-6">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Judul Kerja Praktik</span>
                            <h3 class="text-lg font-headline font-bold text-on-surface leading-snug mt-0.5">{{ $pengajuan->judul_kp }}</h3>
                            <p class="text-xs text-primary font-semibold mt-1">di {{ $pengajuan->nama_instansi }}</p>
                        </div>
                        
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
                            $badgeClass = $badges[$pengajuan->status_pengajuan] ?? 'bg-surface-container text-on-surface-variant';
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase shrink-0 {{ $badgeClass }}">
                            {{ str_replace('_', ' ', $pengajuan->status_pengajuan) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 py-4 border-t border-b border-outline-variant/20 text-xs mb-6">
                        <div>
                            <span class="text-[10px] text-on-surface-variant block mb-1">Dosen Pembimbing</span>
                            <span class="font-bold text-on-surface text-sm">{{ $pengajuan->dosen->nama }}</span>
                            <span class="text-[10px] text-on-surface-variant block font-mono">NIDN: {{ $pengajuan->dosen->nidn }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-on-surface-variant block mb-1">Status Persetujuan Dosen</span>
                            @php
                                $dosenBadges = [
                                    'menunggu' => 'text-error bg-error-container',
                                    'disetujui' => 'text-on-tertiary-fixed-variant bg-tertiary-fixed/30',
                                    'ditolak' => 'text-error bg-error-container'
                                ];
                                $dosenClass = $dosenBadges[$pengajuan->status_persetujuan_dosen] ?? 'text-on-surface-variant bg-surface-container';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold capitalize mt-1 {{ $dosenClass }}">
                                {{ $pengajuan->status_persetujuan_dosen }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] text-on-surface-variant block mb-1">Pembimbing Lapangan</span>
                            <span class="font-bold text-on-surface text-sm">{{ $pengajuan->pembimbing_lapangan }}</span>
                            <span class="text-[10px] text-on-surface-variant block font-mono">{{ $pengajuan->kontak_pembimbing_lapangan }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-on-surface-variant block mb-1">Periode Pelaksanaan</span>
                            <span class="font-bold text-on-surface text-sm">
                                {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <!-- Quick buttons -->
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('mahasiswa.progress') }}" class="px-4 py-2 bg-primary-container text-on-primary-container hover:bg-primary-container/85 text-xs font-bold rounded-xl transition-all">
                            Lihat Monitoring Progres
                        </a>
                        <a href="{{ route('mahasiswa.dokumen') }}" class="px-4 py-2 bg-secondary-container/20 text-[#0060ac] hover:bg-secondary-container/30 text-xs font-bold rounded-xl transition-all">
                            Upload Dokumen & Laporan
                        </a>
                        @if(in_array($pengajuan->status_pengajuan, ['draft', 'ditolak_dosen', 'ditolak_admin']))
                            <a href="{{ route('mahasiswa.pengajuan') }}" class="px-4 py-2 bg-surface-container text-on-surface-variant hover:bg-surface-container-high text-xs font-bold rounded-xl transition-all">
                                Edit Pengajuan
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Progress Bar Timeline -->
                <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300">
                    <h3 class="text-md font-headline font-bold text-primary mb-6">Timeline Progres KP</h3>
                    
                    @php
                        // Determine active step index
                        $steps = [
                            'draft' => 1,
                            'diajukan' => 2,
                            'menunggu_konfirmasi_dosen' => 2,
                            'disetujui_dosen' => 4,
                            'diterima_admin' => 5,
                            'revisi' => 6,
                            'kp_berlangsung' => 6,
                            'laporan_diupload' => 7,
                            'selesai' => 8,
                            'ditolak_dosen' => 1,
                            'ditolak_admin' => 1,
                            'dibatalkan' => 1,
                        ];
                        $currentIndex = $steps[$pengajuan->status_pengajuan] ?? 1;

                        $timeline = [
                            ['label' => 'Draft', 'desc' => 'Pengajuan dibuat'],
                            ['label' => 'Diajukan', 'desc' => 'Menunggu konfirmasi dosen'],
                            ['label' => 'Disetujui Dosen', 'desc' => 'Dosen menyetujui'],
                            ['label' => 'Verifikasi Admin', 'desc' => 'Disetujui Prodi/Admin'],
                            ['label' => 'Berlangsung', 'desc' => 'KP sedang dilaksanakan'],
                            ['label' => 'Laporan', 'desc' => 'Laporan diunggah'],
                            ['label' => 'Selesai', 'desc' => 'Evaluasi selesai'],
                        ];
                    @endphp

                    <div class="relative pl-6 border-l-2 border-outline-variant/30 space-y-6">
                        @foreach($timeline as $index => $item)
                            @php
                                $stepNum = $index + 1;
                                $isCompleted = $stepNum < $currentIndex || $pengajuan->status_pengajuan === 'selesai';
                                $isActive = $stepNum === $currentIndex && $pengajuan->status_pengajuan !== 'selesai';
                            @endphp
                            <div class="relative">
                                <!-- Marker -->
                                <div class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-2 transition-all flex items-center justify-center
                                    {{ $isCompleted ? 'bg-primary border-primary' : ($isActive ? 'bg-white border-primary ring-4 ring-primary-fixed' : 'bg-white border-outline-variant') }}">
                                    @if($isCompleted)
                                        <span class="material-symbols-outlined text-[10px] text-white font-bold">check</span>
                                    @endif
                                </div>
                                <div class="pl-2">
                                    <h4 class="text-xs font-bold {{ $isActive ? 'text-primary' : ($isCompleted ? 'text-on-surface font-semibold' : 'text-outline') }}">
                                        {{ $item['label'] }}
                                    </h4>
                                    <p class="text-[11px] text-on-surface-variant">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Documents status & Comment panel -->
            <div class="space-y-8">
                <!-- Documents Summary -->
                <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300">
                    <h3 class="text-md font-headline font-bold text-primary mb-4">Kelengkapan Dokumen</h3>
                    <div class="space-y-3">
                        @php
                            $docTypes = [
                                'surat_pengajuan' => 'Surat Pengajuan KP',
                                'surat_penerimaan' => 'Surat Penerimaan Instansi',
                                'laporan_kp' => 'Laporan KP',
                                'lampiran' => 'Lampiran Tambahan',
                            ];
                        @endphp
                        @foreach($docTypes as $type => $label)
                            @php
                                $doc = $pengajuan->dokumens->firstWhere('jenis_dokumen', $type);
                                $docStatus = $doc ? $doc->status : 'belum_upload';
                                
                                $statuses = [
                                    'belum_upload' => 'text-on-surface-variant bg-surface-container-high',
                                    'sudah_upload' => 'text-primary bg-primary-container/20',
                                    'perlu_revisi' => 'text-error bg-error-container',
                                    'diterima' => 'text-on-tertiary-fixed-variant bg-tertiary-fixed/30',
                                ];
                                $color = $statuses[$docStatus] ?? 'text-on-surface-variant bg-surface-container';
                            @endphp
                            <div class="flex items-center justify-between p-3 rounded-xl border border-outline-variant/10 hover:bg-surface-container-low transition-colors">
                                <span class="text-xs font-semibold text-on-surface-variant">{{ $label }}</span>
                                <span class="inline-flex px-2 py-0.5 text-[10px] font-bold capitalize rounded-full {{ $color }}">
                                    {{ str_replace('_', ' ', $docStatus) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Latest Comments -->
                <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300">
                    <h3 class="text-md font-headline font-bold text-primary mb-4">Catatan Dosen Pembimbing</h3>
                    
                    @if($pengajuan->catatan_dosen && $pengajuan->status_persetujuan_dosen === 'ditolak')
                        <div class="p-4 border border-error/20 bg-error-container/20 rounded-xl mb-4 text-xs">
                            <span class="font-bold text-error block mb-1">Catatan Penolakan Dosen:</span>
                            <p class="text-on-error-container italic">"{{ $pengajuan->catatan_dosen }}"</p>
                        </div>
                    @endif

                    <div class="space-y-4">
                        <livewire:mahasiswa.komentar-panel :pengajuan-id="$pengajuan->id" />
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

