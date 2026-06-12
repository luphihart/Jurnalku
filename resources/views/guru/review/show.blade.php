<x-app-layout>
    <x-slot name="header">
        Detail Jurnal Murid
    </x-slot>

    <!-- BACK TO FEED LINK -->
    <div class="mb-4">
        <a href="{{ route('guru.review.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke Daftar Review
        </a>
    </div>

    <!-- MAIN TWO-COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT COLUMN: DETAIL KEGIATAN & FOTO (Span 2) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Detail Jurnal Card -->
            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-6">
                    <div>
                        <span class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30 px-2.5 py-1 rounded-full">
                            {{ $jurnal->tanggal_kegiatan->format('d F Y') }}
                        </span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 ml-2">
                            Pukul {{ substr($jurnal->jam_mulai, 0, 5) }} - {{ substr($jurnal->jam_selesai, 0, 5) }}
                        </span>
                    </div>
                    <div>
                        @if($jurnal->status_jurnal === 'disetujui')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disetujui
                            </span>
                        @elseif($jurnal->status_jurnal === 'revisi')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-600 dark:bg-rose-950/30 dark:text-rose-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span> Perlu Revisi
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-600 dark:bg-amber-950/30 dark:text-amber-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu Review
                            </span>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Kegiatan</h4>
                        <div class="text-slate-800 dark:text-slate-200 text-sm leading-relaxed whitespace-pre-line bg-slate-50 dark:bg-slate-950/40 p-4 rounded-xl border border-slate-100 dark:border-slate-800">
                            {{ $jurnal->deskripsi_kegiatan }}
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kendala & Solusi</h4>
                        <div class="text-slate-800 dark:text-slate-200 text-sm leading-relaxed whitespace-pre-line bg-slate-50 dark:bg-slate-950/40 p-4 rounded-xl border border-slate-100 dark:border-slate-800">
                            {{ $jurnal->kendala ?: 'Tidak ada kendala yang dilaporkan.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumentasi Foto Card -->
            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Foto Dokumentasi Kegiatan</h4>
                
                @if($jurnal->fotos->count() > 0)
                     <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($jurnal->fotos as $foto)
                            <div class="relative group rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden bg-slate-950/5">
                                <img src="{{ asset('storage/' . $foto->path) }}" class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105" alt="Foto Kegiatan">
                                <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <a href="{{ asset('storage/' . $foto->path) }}" target="_blank" class="py-2 px-4 bg-white/90 dark:bg-slate-900/90 hover:bg-white dark:hover:bg-slate-900 text-slate-800 dark:text-white text-xs font-bold rounded-lg transition-colors">
                                        Lihat Ukuran Penuh
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center text-slate-400 dark:text-slate-500 border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl">
                        <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                        <p class="text-xs">Tidak ada dokumentasi foto yang diunggah</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT COLUMN: PROFIL MURID & PANEL VERIFIKASI (Span 1) -->
        <div class="space-y-6">
            
            <!-- Profil Murid Bento Card -->
            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Profil Pembuat Jurnal</h4>
                
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-slate-200 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 flex items-center justify-center font-bold text-lg text-slate-700 dark:text-slate-300 overflow-hidden">
                        @if($jurnal->murid->user->avatar)
                            <img src="{{ asset('storage/' . $jurnal->murid->user->avatar) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($jurnal->murid->user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 dark:text-white leading-tight">{{ $jurnal->murid->user->name }}</h5>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">NIS. {{ $jurnal->murid->nis }} ({{ $jurnal->murid->kelas }})</p>
                    </div>
                </div>

                <div class="space-y-3.5 text-sm pt-4 border-t border-slate-100 dark:border-slate-800">
                    <div>
                        <p class="text-xs text-slate-400">Kompetensi Keahlian (Jurusan):</p>
                        <p class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5">{{ $jurnal->murid->jurusan }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Tempat PKL:</p>
                        <p class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5">{{ $jurnal->murid->tempatPkl ? $jurnal->murid->tempatPkl->nama_perusahaan : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Pembimbing Perusahaan:</p>
                        <p class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5">{{ $jurnal->murid->tempatPkl ? $jurnal->murid->tempatPkl->nama_pembimbing : '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Panel Verifikasi Aksi Card -->
            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm" x-data="{ actionSubmitted: false }">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Verifikasi & Tindakan</h4>
                
                <div class="space-y-3">
                    @if($jurnal->status_jurnal === 'menunggu')
                        <form action="{{ route('guru.review.approve', $jurnal->id) }}" method="POST" @submit="actionSubmitted = true">
                            @csrf
                            <button type="submit" :disabled="actionSubmitted" class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-white font-bold text-sm shadow-lg shadow-emerald-500/10 hover:shadow-emerald-500/20 transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Setujui Jurnal
                            </button>
                        </form>
                    @endif

                    @if($jurnal->status_jurnal !== 'revisi')
                        <form action="{{ route('guru.review.revision', $jurnal->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin meminta murid merevisi jurnal ini? Status jurnal akan diubah menjadi Perlu Revisi dan murid dapat mengeditnya kembali.') && (actionSubmitted = true)">
                            @csrf
                            <button type="submit" :disabled="actionSubmitted" class="w-full py-3 px-4 rounded-xl border border-rose-500/50 dark:border-rose-500/30 hover:bg-rose-500/10 text-rose-500 dark:text-rose-450 font-bold text-sm transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Minta Revisi Jurnal
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('guru.review.edit', $jurnal->id) }}" class="w-full py-3 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-sm text-center transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit Jurnal Ini
                    </a>

                    <a href="{{ route('guru.review.export-pdf', $jurnal->murid->id) }}" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm text-center transition-all flex items-center justify-center gap-2 shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export Seluruh Jurnal Murid
                    </a>

                    <form action="{{ route('guru.review.destroy', $jurnal->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin menghapus jurnal ini (soft delete)? Murid dapat membuat ulang.') && (actionSubmitted = true)">
                        @csrf
                        @method('DELETE')
                        <button type="submit" :disabled="actionSubmitted" class="w-full py-3 px-4 rounded-xl border border-rose-200 dark:border-rose-900 hover:bg-rose-50 dark:hover:bg-rose-950/20 text-rose-600 dark:text-rose-400 font-bold text-sm transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus Jurnal
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
