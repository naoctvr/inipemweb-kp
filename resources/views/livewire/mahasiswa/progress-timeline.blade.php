<div>
    @section('page_title', 'Monitoring Progres Kerja Praktik')

    @if(!$pengajuan)
        <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm max-w-xl mx-auto text-center space-y-4">
            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Pengajuan Aktif</h3>
            <p class="text-sm text-slate-500">Log monitoring progres hanya tampil setelah Anda mengajukan usulan KP.</p>
        </div>
    @else
        <div class="max-w-2xl mx-auto bg-white border border-slate-100 rounded-3xl shadow-sm p-6 lg:p-8">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Timeline Riwayat Aksi</h3>
                    <p class="text-xs text-slate-500">Mencatat seluruh perubahan status pengajuan KP secara realtime.</p>
                </div>
                <span class="inline-flex px-2.5 py-0.5 text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100 rounded-full uppercase">
                    {{ str_replace('_', ' ', $pengajuan->status_pengajuan) }}
                </span>
            </div>

            <!-- Vertical Timeline -->
            <div class="relative pl-8 border-l-2 border-slate-100 space-y-8">
                @forelse($history as $log)
                    <div class="relative">
                        <!-- Marker Icon -->
                        <div class="absolute -left-[41px] top-1 w-6 h-6 rounded-full bg-indigo-50 border-2 border-indigo-600 flex items-center justify-center shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-4">
                                <h4 class="text-sm font-bold text-slate-800 capitalize">{{ str_replace('_', ' ', $log->tahap) }}</h4>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $log->tanggal->format('d M Y H:i') }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100/50">
                                {{ $log->deskripsi }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 text-center py-6">Log progres belum terekam.</p>
                @endforelse
            </div>
        </div>
    @endif
</div>
