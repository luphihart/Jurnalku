<x-app-layout>
    <x-slot name="header">
        Dashboard Murid
    </x-slot>

    <!-- WELCOME CARD & WORK SUMMARY -->
    <div class="p-6 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-900 to-indigo-950 border border-slate-800 shadow-lg mb-6 relative overflow-hidden">
        <!-- Ambient light glow -->
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-indigo-500/10 blur-[80px] pointer-events-none"></div>
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span>Halo, {{ auth()->user()->name }}!</span>
                    <span class="animate-bounce">👋</span>
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed max-w-2xl">
                    @if(!auth()->user()->murid->tempat_pkl_id || !auth()->user()->murid->guru_id)
                        Status penempatan PKL Anda belum lengkap. Silakan hubungi admin sekolah untuk menyelesaikan plotting Tempat PKL dan Guru Pembimbing Anda.
                    @elseif($hasFilledToday)
                        <span class="text-emerald-400 font-semibold flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Hebat! Anda sudah mengisi jurnal harian untuk hari ini.</span> Tetap pertahaman kedisiplinan Anda saat melaksanakan PKL di <strong>{{ auth()->user()->murid->tempatPkl->nama_perusahaan }}</strong>.
                    @else
                        <span class="text-amber-400 font-semibold flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> Perhatian: Anda belum mengisi jurnal harian untuk hari ini.</span> Jangan lupa untuk segera mencatat kegiatan PKL hari ini agar progres bimbingan Anda terpantau dengan baik.
                    @endif
                </p>
            </div>
            @if(auth()->user()->murid->tempat_pkl_id && auth()->user()->murid->guru_id && !$hasFilledToday)
                <a href="{{ route('murid.journal.create') }}" class="py-2.5 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs transition-all shadow-md shadow-blue-500/20 whitespace-nowrap self-start md:self-center flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Isi Jurnal Hari Ini
                </a>
            @endif
        </div>
    </div>

    <!-- BENTO GRID CONTAINER -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- CARD A: RINGKASAN STATUS JURNAL (Span 2 col, Row span 2) -->
        <div class="md:col-span-2 md:row-span-2 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Progres Penulisan Jurnal</h3>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400">Periode PKL</span>
                </div>
                
                <!-- Progress Bars -->
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="font-medium text-slate-600 dark:text-slate-400">Jurnal Disetujui</span>
                            <span class="font-bold text-emerald-500">{{ $stats['jurnal_disetujui'] }} / {{ $stats['total_jurnal'] }}</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 h-3 rounded-full overflow-hidden">
                            <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $stats['total_jurnal'] > 0 ? ($stats['jurnal_disetujui'] / $stats['total_jurnal']) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="font-medium text-slate-600 dark:text-slate-400">Menunggu Review Guru</span>
                            <span class="font-bold text-amber-500">{{ $stats['jurnal_menunggu'] }} / {{ $stats['total_jurnal'] }}</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 h-3 rounded-full overflow-hidden">
                            <div class="bg-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ $stats['total_jurnal'] > 0 ? ($stats['jurnal_menunggu'] / $stats['total_jurnal']) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Pembimbing & Tempat PKL -->
                <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Tempat PKL:</p>
                        <p class="font-semibold text-slate-900 dark:text-white">{{ auth()->user()->murid->tempatPkl ? auth()->user()->murid->tempatPkl->nama_perusahaan : 'Belum Ditugaskan' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ auth()->user()->murid->tempatPkl ? auth()->user()->murid->tempatPkl->nama_pembimbing : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Guru Pembimbing:</p>
                        <p class="font-semibold text-slate-900 dark:text-white">{{ auth()->user()->murid->guru ? auth()->user()->murid->guru->user->name : 'Belum Ditugaskan' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ auth()->user()->murid->guru ? 'NIP. ' . auth()->user()->murid->guru->nip : '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Action Button -->
            <div class="mt-6 flex gap-3">
                <a href="{{ route('murid.journal.create') }}" class="flex-1 py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm text-center shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Isi Jurnal Hari Ini
                </a>
                <a href="{{ route('murid.journal.export-pdf') }}" class="py-3 px-4 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold text-sm transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Cetak PDF
                </a>
            </div>
        </div>

        <!-- CARD D: PENGUMUMAN PKL TERBARU (Span 1 col, Row span 2) -->
        <div class="md:col-span-1 md:row-span-2 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
            <div class="flex-1 flex flex-col min-h-0">
                <div class="flex items-center justify-between mb-4 flex-shrink-0">
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Pengumuman Terbaru</h3>
                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>

                <div class="flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/80 pr-1 space-y-4">
                    @forelse($announcements as $announcement)
                        <div class="pt-3 first:pt-0">
                            <span class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30 px-2 py-0.5 rounded-md">{{ $announcement->published_at->format('d M Y') }}</span>
                            <h4 class="font-bold text-sm text-slate-900 dark:text-white mt-1.5 leading-snug">{{ $announcement->title }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-3 leading-relaxed">{{ strip_tags($announcement->content) }}</p>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center text-slate-400 dark:text-slate-500 py-8">
                            <svg class="w-12 h-12 text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75 75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
                            <p class="text-xs">Belum ada pengumuman PKL</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- CARD B: TOTAL JURNAL (1 col, 1 row) -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Jurnal</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_jurnal'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Sudah dimasukkan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- CARD C: JURNAL MENUNGGU REVIEW (1 col, 1 row) -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Menunggu Review</p>
                <h3 class="font-bold text-3xl text-amber-500 mt-1">{{ $stats['jurnal_menunggu'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perlu verifikasi guru</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- CARD E: JURNAL BULAN INI (1 col, 1 row) -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jurnal Bulan Ini</p>
                <h3 class="font-bold text-3xl text-emerald-500 mt-1">{{ $stats['jurnal_bulan_ini'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Entri bulan berjalan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>

    </div>
</x-app-layout>
