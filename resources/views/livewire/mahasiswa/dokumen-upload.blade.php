<div>
    @section('page_title', 'Unggah Dokumen & Laporan Kerja Praktik')


    <!-- Local Component Toast/Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-500 flex items-center justify-between shadow-sm animate-fade-in text-emerald-800">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-xs font-bold">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 flex items-center justify-between shadow-sm animate-fade-in text-rose-800">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span class="text-xs font-bold">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if(!$pengajuan)
        <!-- No active application -->
        <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm max-w-xl mx-auto text-center space-y-4">
            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Pengajuan Aktif</h3>
            <p class="text-sm text-slate-500">Anda harus membuat pengajuan KP terlebih dahulu sebelum dapat mengunggah dokumen administrasi.</p>
            <a href="{{ route('mahasiswa.pengajuan') }}" class="inline-flex px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition-all">
                Buat Pengajuan KP
            </a>
        </div>
    @else
        <!-- Grid of uploads -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @php
                $docTypes = [
                    'surat_pengajuan' => [
                        'label' => 'Surat Pengajuan KP',
                        'desc' => 'Unggah scan surat pengajuan KP dari kampus.',
                        'field' => 'file_surat_pengajuan',
                    ],
                    'surat_penerimaan' => [
                        'label' => 'Surat Penerimaan Instansi',
                        'desc' => 'Unggah scan surat balasan/diterima dari instansi KP.',
                        'field' => 'file_surat_penerimaan',
                    ],
                    'laporan_kp' => [
                        'label' => 'Laporan KP',
                        'desc' => 'Unggah dokumen Laporan KP (dalam format PDF/DOC).',
                        'field' => 'file_laporan_kp',
                    ],
                    'lampiran' => [
                        'label' => 'Lampiran Tambahan',
                        'desc' => 'Unggah lampiran pendukung seperti dokumentasi kegiatan.',
                        'field' => 'file_lampiran',
                    ],
                ];
            @endphp

            @foreach($docTypes as $key => $info)
                @php
                    $doc = $pengajuan->dokumens->firstWhere('jenis_dokumen', $key);
                    $docStatus = $doc ? $doc->status : 'belum_upload';
                    
                    $statusColors = [
                        'belum_upload' => 'bg-slate-100 text-slate-600',
                        'sudah_upload' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                        'perlu_revisi' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                    ];
                    $badgeClass = $statusColors[$docStatus] ?? 'bg-slate-100 text-slate-600';
                @endphp
                
                <div wire:key="doc-card-{{ $key }}" class="p-6 bg-white border border-slate-100 rounded-2xl shadow-sm flex flex-col justify-between">
                    <div>
                        <!-- Header -->
                        <div class="flex items-start justify-between gap-4 mb-2">
                            <h4 class="text-sm font-bold text-slate-800">{{ $info['label'] }}</h4>
                            <span class="inline-flex px-2.5 py-0.5 text-[10px] font-bold capitalize rounded border {{ $badgeClass }}">
                                {{ str_replace('_', ' ', $docStatus) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mb-6">{{ $info['desc'] }} (Maksimal {{ $maxSizeMb }}MB)</p>

                        @if($doc)
                            <!-- File Meta & Catatan -->
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl mb-6 flex items-center justify-between">
                                <div class="overflow-hidden mr-3">
                                    <span class="text-xs font-semibold text-slate-700 block truncate">{{ $doc->nama_file }}</span>
                                    <span class="text-[9px] text-slate-400 font-mono">{{ $doc->updated_at->diffForHumans() }}</span>
                                </div>
                                <button wire:click="download({{ $doc->id }})" class="p-1.5 text-indigo-600 bg-white hover:bg-indigo-50 rounded-lg shadow-sm border border-slate-100 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0L8 8m4-4v12"></path></svg>
                                </button>
                            </div>

                            @if($doc->catatan)
                                <div class="p-3.5 bg-rose-50 border border-rose-100 rounded-xl mb-6 text-xs text-rose-800">
                                    <strong class="block mb-1">Catatan/Revisi:</strong>
                                    <p class="italic">"{{ $doc->catatan }}"</p>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Upload Form (If editable) -->
                    @if($docStatus === 'belum_upload' || $docStatus === 'perlu_revisi' || $docStatus === 'sudah_upload')
                        <div class="pt-4 border-t border-slate-50">
                            <div class="space-y-3">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center gap-3">
                                        <input type="file" wire:model="{{ $info['field'] }}" id="input-file-{{ $key }}" class="sr-only" />
                                        <label for="input-file-{{ $key }}" class="flex-1 cursor-pointer flex items-center justify-center gap-2 py-2 border border-dashed border-slate-300 hover:border-indigo-400 hover:bg-indigo-50/20 rounded-xl text-xs font-medium text-slate-500 hover:text-indigo-600 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            Pilih File {{ $doc ? '(Ganti)' : '' }}
                                        </label>
                                        
                                        @if($this->{$info['field']})
                                            <button type="button" wire:click="unggah('{{ $key }}')" wire:loading.attr="disabled" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-md transition-all">
                                                <span wire:loading.remove wire:target="unggah('{{ $key }}')">Unggah</span>
                                                <span wire:loading wire:target="unggah('{{ $key }}')" class="flex items-center gap-1.5 justify-center">
                                                    <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                    Mengunggah...
                                                </span>
                                            </button>
                                        @endif
                                    </div>

                                    @if($this->{$info['field']})
                                        <div class="text-xs text-indigo-600 font-semibold px-1">
                                            File terpilih: {{ $this->{$info['field']}->getClientOriginalName() }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Livewire loading progress indicator -->
                                <div wire:loading wire:target="{{ $info['field'] }}" class="text-[10px] text-indigo-600 font-semibold flex items-center gap-1.5">
                                    <svg class="animate-spin h-3.5 w-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Mengunggah ke browser...
                                </div>

                                @error($info['field'])
                                    <span class="text-xs text-rose-600 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
