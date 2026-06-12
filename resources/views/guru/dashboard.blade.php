<x-app-layout>
    <x-slot name="header">
        Dashboard Guru Pembimbing
    </x-slot>

    <!-- WELCOME CARD & WORK SUMMARY -->
    <div class="p-6 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-900 to-purple-950 border border-slate-800 shadow-lg mb-6 relative overflow-hidden">
        <!-- Ambient light glow -->
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-purple-500/10 blur-[80px] pointer-events-none"></div>
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span>Selamat Datang Kembali, {{ auth()->user()->name }}!</span>
                    <span class="animate-bounce">👋</span>
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed max-w-2xl">
                    @if($stats['jurnal_menunggu_review'] > 0)
                        Anda memiliki <strong class="text-amber-400 font-semibold">{{ $stats['jurnal_menunggu_review'] }} jurnal</strong> bimbingan murid yang belum ditinjau. Mohon verifikasi segera untuk memantau aktivitas harian mereka.
                    @else
                        Semua jurnal bimbingan murid Anda hari ini sudah diperiksa dan disetujui. Terima kasih atas dedikasi bimbingan Anda!
                    @endif
                </p>
            </div>
            @if($stats['jurnal_menunggu_review'] > 0)
                <a href="{{ route('guru.review.index') }}" class="py-2.5 px-5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-semibold text-xs transition-all shadow-md shadow-purple-500/20 whitespace-nowrap self-start md:self-center">
                    Tinjau Jurnal Sekarang
                </a>
            @endif
        </div>
    </div>

    <!-- BENTO GRID CONTAINER -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        
        <!-- CARD 1: TOTAL SISWA BIMBINGAN -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Murid Bimbingan</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_murid_bimbingan'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Siswa ditugaskan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <!-- CARD 2: JURNAL MASUK HARI INI -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Masuk Hari Ini</p>
                <h3 class="font-bold text-3xl text-emerald-500 mt-1">{{ $stats['jurnal_masuk_hari_ini'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Jurnal masuk terbaru</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            </div>
        </div>

        <!-- CARD 3: JURNAL MENUNGGU REVIEW -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Belum Direview</p>
                <h3 class="font-bold text-3xl text-amber-500 mt-1">{{ $stats['jurnal_menunggu_review'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perlu verifikasi</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- CARD 4: TOTAL MONITORING KUNJUNGAN -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kunjungan Monitoring</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_monitoring'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kunjungan terlaksana</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/30 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

    </div>

    <!-- DOUBLE-COLUMN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- CARD A: ACTION PANEL (Span 2 col) -->
        <div class="lg:col-span-2 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white mb-2">Panel Aksi Peninjauan PKL</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Kelola dan tinjau kemajuan murid bimbingan Anda dengan mudah di bawah ini.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('guru.review.index') }}" class="p-5 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50 hover:bg-slate-100 dark:bg-slate-950/20 dark:hover:bg-slate-800/80 transition-all flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-500 text-white flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900 dark:text-white">Validasi Jurnal Murid</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tinjau, setujui, edit, atau hapus jurnal harian yang dikirim oleh siswa.</p>
                            @if($stats['jurnal_menunggu_review'] > 0)
                                <span class="inline-block text-[10px] font-bold text-white bg-amber-500 px-2 py-0.5 rounded-full mt-2">{{ $stats['jurnal_menunggu_review'] }} Perlu Tinjauan</span>
                            @endif
                        </div>
                    </a>

                    <a href="{{ route('guru.monitoring.create') }}" class="p-5 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50 hover:bg-slate-100 dark:bg-slate-950/20 dark:hover:bg-slate-800/80 transition-all flex items-start gap-4">
                        <div class="w-10 h-10 rounded-lg bg-purple-500 text-white flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900 dark:text-white">Buat Catatan Monitoring</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Catat monitoring kunjungan fisik ke industri lengkap dengan foto dokumentasi.</p>
                        </div>
                    </a>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-150 dark:border-slate-800/80 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('guru.rekap-bimbingan.pdf') }}" class="py-3 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-xs text-center transition-all flex items-center justify-center gap-2 shadow-sm">
                        <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export Rekap Bimbingan (PDF)
                    </a>
                    <a href="{{ route('guru.rekap-bimbingan.excel') }}" class="py-3 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-xs text-center transition-all flex items-center justify-center gap-2 shadow-sm">
                        <svg class="w-4 h-4 text-emerald-555" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export Rekap Bimbingan (Excel)
                    </a>
                </div>
            </div>
        </div>

        <!-- CARD B: RIWAYAT MONITORING TERBARU (Span 1 col) -->
        <div class="lg:col-span-1 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
            <div class="flex flex-col min-h-0 h-full">
                <div class="flex items-center justify-between mb-4 flex-shrink-0">
                    <h3 class="font-bold text-base text-slate-900 dark:text-white">Monitoring Terbaru</h3>
                    <a href="{{ route('guru.monitoring.index') }}" class="text-xs text-blue-600 hover:text-blue-500 dark:text-blue-400 font-semibold">Semua</a>
                </div>

                <div class="flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/80 space-y-4 pr-1">
                    @forelse($recentMonitorings as $monitoring)
                        <div class="pt-3 first:pt-0 flex flex-col gap-1">
                            <span class="text-[10px] font-semibold text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/30 px-2 py-0.5 rounded-md self-start">{{ $monitoring->tanggal_kunjungan->format('d M Y') }}</span>
                            <h4 class="font-bold text-sm text-slate-900 dark:text-white leading-snug">{{ $monitoring->tempatPkl->nama_perusahaan }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">{{ $monitoring->catatan_monitoring }}</p>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center text-slate-400 dark:text-slate-500 py-8">
                            <svg class="w-12 h-12 text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                            <p class="text-xs">Belum ada kunjungan monitoring</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
