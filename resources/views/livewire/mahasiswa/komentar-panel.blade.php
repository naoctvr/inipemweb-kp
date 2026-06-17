<div class="space-y-4">
    @forelse($comments as $comment)
        <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100/60 text-xs">
            <div class="flex items-center justify-between mb-1.5">
                <span class="font-bold text-slate-800">{{ $comment->dosen->nama }}</span>
                <span class="text-slate-400 font-mono text-[9px]">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-slate-650 leading-relaxed">{{ $comment->isi_komentar }}</p>
            
            @if($comment->status_komentar === 'revisi')
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[8px] font-bold bg-amber-100 text-amber-800 uppercase mt-2">
                    Perlu Revisi
                </span>
            @elseif($comment->status_komentar === 'diterima')
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[8px] font-bold bg-emerald-100 text-emerald-800 uppercase mt-2">
                    Disetujui
                </span>
            @endif
        </div>
    @empty
        <p class="text-xs text-slate-400 text-center py-6">Belum ada diskusi bimbingan dari dosen pembimbing.</p>
    @endforelse
</div>
