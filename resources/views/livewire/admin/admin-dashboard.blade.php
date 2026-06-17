<div>
    @section('page_title', 'Dashboard')

    <!-- Statistics Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-stack-lg">
        <!-- Total Mahasiswa -->
        <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-primary/5 rounded-lg text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined">groups</span>
                </div>
                <span class="text-[#27c38a] text-xs font-semibold flex items-center gap-1">
                    Aktif <span class="material-symbols-outlined text-sm">trending_up</span>
                </span>
            </div>
            <h3 class="text-on-surface-variant text-xs font-semibold uppercase tracking-wider mb-1">Total Mahasiswa</h3>
            <p class="text-3xl font-headline font-bold text-on-surface">{{ $stats['total_mahasiswa'] }}</p>
        </div>

        <!-- Total Dosen -->
        <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-secondary-container/10 text-secondary group-hover:bg-secondary group-hover:text-on-secondary transition-colors">
                    <span class="material-symbols-outlined">person_pin_circle</span>
                </div>
                <span class="text-on-surface-variant opacity-50 text-xs font-semibold">Aktif</span>
            </div>
            <h3 class="text-on-surface-variant text-xs font-semibold uppercase tracking-wider mb-1">Total Dosen</h3>
            <p class="text-3xl font-headline font-bold text-on-surface">{{ $stats['total_dosen'] }}</p>
        </div>

        <!-- Total Pengajuan -->
        <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-tertiary-fixed-dim/20 text-on-tertiary-fixed-variant group-hover:bg-tertiary-fixed group-hover:text-on-tertiary-fixed transition-colors">
                    <span class="material-symbols-outlined">assignment_turned_in</span>
                </div>
                <span class="text-[#27c38a] text-xs font-semibold flex items-center gap-1">
                    Total <span class="material-symbols-outlined text-sm">trending_up</span>
                </span>
            </div>
            <h3 class="text-on-surface-variant text-xs font-semibold uppercase tracking-wider mb-1">Total Pengajuan</h3>
            <p class="text-3xl font-headline font-bold text-on-surface">{{ $stats['total_pengajuan'] }}</p>
        </div>

        <!-- Menunggu Konfirmasi -->
        <div class="glass-card p-6 rounded-xl hover:-translate-y-1 transition-all duration-300 group ring-2 ring-error/5 border-error/10">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-error/10 text-error group-hover:bg-error group-hover:text-on-error transition-colors">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
                @if(($stats['menunggu_dosen'] + $stats['menunggu_admin']) > 0)
                    <span class="bg-error text-on-error text-[10px] px-2 py-0.5 rounded-full animate-pulse font-bold">Action Required</span>
                @else
                    <span class="bg-surface-container text-on-surface-variant text-[10px] px-2 py-0.5 rounded-full font-bold">Clear</span>
                @endif
            </div>
            <h3 class="text-on-surface-variant text-xs font-semibold uppercase tracking-wider mb-1">Menunggu Tindakan</h3>
            <p class="text-3xl font-headline font-bold text-on-surface">{{ $stats['menunggu_dosen'] + $stats['menunggu_admin'] }}</p>
        </div>
    </div>

    <!-- Middle Section: Graph and Quota -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-stack-lg">
        <!-- Analytics Graph Placeholder -->
        <div class="lg:col-span-2 glass-card p-6 rounded-xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-md font-headline font-bold text-primary">Status Pengajuan KP</h2>
                <span class="text-xs font-semibold text-on-surface-variant">Data Kumulatif</span>
            </div>
            <div class="h-64 relative flex items-end justify-between gap-2 pt-4 px-2">
                @foreach($graphData as $label => $count)
                    @php
                        $percent = $maxCount > 0 ? ($count / $maxCount) * 80 + 5 : 5;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                        <div class="w-full bg-primary-container/15 rounded-t-lg transition-all duration-500 hover:bg-primary-container/30 relative group cursor-pointer" style="height: {{ $percent }}%">
                            <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-on-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-20">
                                {{ $count }}
                            </div>
                        </div>
                        <span class="text-[10px] md:text-xs font-semibold text-on-surface-variant text-center truncate w-full">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kuota Dosen -->
        <div class="glass-card p-6 rounded-xl flex flex-col">
            <h2 class="text-md font-headline font-bold text-primary mb-6">Kuota Bimbingan Dosen</h2>
            <div class="space-y-6 flex-1 overflow-y-auto pr-2 max-h-64">
                @forelse($allDosens as $dosen)
                    @php
                        $mhsCount = 5 - $dosen->sisa_slot;
                        $percent = ($mhsCount / 5) * 100;
                        $colorClass = $dosen->sisa_slot === 0 ? 'bg-error' : ($dosen->sisa_slot <= 1 ? 'bg-amber-500' : 'bg-primary');
                        $textColor = $dosen->sisa_slot === 0 ? 'text-error' : ($dosen->sisa_slot <= 1 ? 'text-amber-600' : 'text-primary');
                    @endphp
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-xs text-on-surface truncate pr-2">{{ $dosen->nama }}</span>
                            <span class="text-xs font-bold shrink-0 {{ $textColor }}">{{ $mhsCount }}/5</span>
                        </div>
                        <div class="h-2 w-full bg-surface-container-high rounded-full overflow-hidden">
                            <div class="h-full {{ $colorClass }} transition-all duration-1000" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-on-surface-variant text-center py-4">Belum ada dosen terdaftar.</p>
                @endforelse
            </div>
            <a href="{{ route('admin.dosen') }}" class="mt-6 w-full py-2 border-2 border-primary text-primary font-semibold text-xs rounded-lg hover:bg-primary hover:text-on-primary transition-all text-center">
                Lihat Semua Dosen
            </a>
        </div>
    </div>

    <!-- Latest Submissions Table -->
    <section class="glass-card rounded-xl overflow-hidden mb-6">
        <div class="px-6 py-5 flex justify-between items-center border-b border-outline-variant/30">
            <h2 class="text-md font-headline font-bold text-primary">Pengajuan Terbaru</h2>
            <a href="{{ route('admin.pengajuan') }}" class="text-primary text-xs font-bold px-4 py-2 hover:bg-primary/5 rounded-lg transition-colors">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Mahasiswa</th>
                        <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Instansi & Judul KP</th>
                        <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($recentPengajuans as $pengajuan)
                        <tr class="hover:bg-surface-container-lowest transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary font-bold text-xs uppercase shrink-0">
                                        {{ strtoupper(substr($pengajuan->mahasiswa->nama, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-on-surface truncate">{{ $pengajuan->mahasiswa->nama }}</p>
                                        <p class="text-[11px] text-on-surface-variant font-mono">{{ $pengajuan->mahasiswa->nim }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-on-surface truncate max-w-[200px]">{{ $pengajuan->nama_instansi }}</p>
                                <p class="text-xs text-on-surface-variant truncate max-w-[200px]">{{ $pengajuan->judul_kp }}</p>
                            </td>
                            <td class="px-6 py-4">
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
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ str_replace('_', ' ', $pengajuan->status_pengajuan) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.pengajuan') }}" class="inline-flex p-2 text-on-surface-variant hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined">visibility</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-xs text-on-surface-variant">Belum ada pengajuan terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

