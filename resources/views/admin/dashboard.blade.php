<x-app-layout>
    <x-slot name="header">
        Dashboard Administrator
    </x-slot>

    <!-- WELCOME CARD & WORK SUMMARY -->
    <div class="p-6 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-900 to-blue-950 border border-slate-800 shadow-lg mb-6 relative overflow-hidden">
        <!-- Ambient light glow -->
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-blue-500/10 blur-[80px] pointer-events-none"></div>
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span>Selamat Datang Kembali, {{ auth()->user()->name }}!</span>
                    <span class="animate-bounce">👋</span>
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed max-w-2xl">
                    @if($stats['unplotted_count'] > 0)
                        Sistem JURNALKU mendeteksi ada <strong class="text-amber-400 font-semibold">{{ $stats['unplotted_count'] }} murid</strong> yang belum lengkap plotting penempatannya (belum diplot guru pembimbing atau industri). Silakan atur segera.
                    @else
                        Semua murid telah ter-plot ke Tempat PKL & Guru Pembimbing secara lengkap. Kerja bagus! Sistem berjalan dengan normal.
                    @endif
                </p>
            </div>
            @if($stats['unplotted_count'] > 0)
                <a href="{{ route('admin.plotting.index') }}" class="py-2.5 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs transition-all shadow-md shadow-blue-500/20 whitespace-nowrap self-start md:self-center">
                    Atur Plotting Sekarang
                </a>
            @endif
        </div>
    </div>

    <!-- BENTO GRID CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        <!-- CARD 1: TOTAL SISWA -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Murid PKL</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_murid'] }}</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Siswa terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

        <!-- CARD 2: TOTAL GURU PEMBIMBING -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Guru Pembimbing</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_guru'] }}</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Pembimbing terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>

        <!-- CARD 3: TOTAL TEMPAT PKL -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tempat PKL</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_tempat_pkl'] }}</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Industri/Perusahaan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-500 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- CARD 4: TOTAL JURNAL -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Jurnal</p>
                <h3 class="font-bold text-3xl text-slate-950 dark:text-white mt-1">{{ $stats['total_jurnal'] }}</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Telah diisi murid</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/30 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

    </div>

    <!-- DOUBLE COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- CARD A: STATISTIK STATUS JURNAL (Span 2 col) -->
        <div class="lg:col-span-2 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white mb-2">Rasio Peninjauan Jurnal PKL</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Perbandingan rasio jurnal disetujui oleh pembimbing vs jurnal baru menunggu review.</p>

                <div class="space-y-6">
                    @foreach($statusStats as $statusStat)
                        @php
                            $percentage = $stats['total_jurnal'] > 0 ? ($statusStat['count'] / $stats['total_jurnal']) * 100 : 0;
                            $barColor = $statusStat['status'] === 'Disetujui' ? 'bg-emerald-500 shadow-emerald-500/10' : 'bg-amber-500 shadow-amber-500/10';
                            $textColor = $statusStat['status'] === 'Disetujui' ? 'text-emerald-500' : 'text-amber-500';
                        @endphp
                        <div>
                            <div class="flex justify-between items-center text-sm mb-2">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $statusStat['status'] }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $statusStat['count'] }}</span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">({{ number_format($percentage, 1) }}%)</span>
                                </div>
                            </div>
                            <div class="w-full bg-slate-100 dark:bg-slate-800 h-4 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-700 {{ $barColor }} shadow-md" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.murid.index') }}" class="py-3 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm text-center transition-colors">
                    Kelola Murid
                </a>
                <a href="{{ route('admin.announcement.index') }}" class="py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm text-center shadow-lg shadow-blue-500/15 transition-all">
                    Buat Pengumuman Baru
                </a>
            </div>
        </div>

        <!-- CARD B: JURNAL BULANAN (Span 1 col) -->
        <div class="lg:col-span-1 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
            <div class="flex flex-col min-h-0 h-full">
                <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4 flex-shrink-0">Pengisian Jurnal Bulanan</h3>

                <div class="flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/85 space-y-3 pr-1">
                    @forelse($monthlyStats as $stat)
                        <div class="pt-2.5 first:pt-0 flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $stat['label'] }}</span>
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $stat['value'] }} Jurnal</span>
                                <div class="w-12 bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                                    <div class="bg-blue-600 h-full rounded-full" style="width: {{ min(100, $stat['value']) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center text-slate-500 dark:text-slate-400 py-8">
                            <svg class="w-12 h-12 text-slate-350 dark:text-slate-650 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <p class="text-xs">Belum ada statistik jurnal bulanan</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
