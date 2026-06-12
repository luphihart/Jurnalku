<x-app-layout>
    <x-slot name="header">
        Jurnal Kegiatan Harian
    </x-slot>

    <!-- Top Action Bar -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        
        <!-- Search and Filter Form -->
        <form method="GET" action="{{ route('murid.journal.index') }}" class="flex flex-wrap items-center gap-3 flex-1 max-w-2xl">
            <div class="relative flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari isi kegiatan atau tanggal..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">
                <div class="absolute left-3 top-3 text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <select name="status" class="py-2.5 pl-4 pr-10 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Review</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="revisi" {{ request('status') === 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
            </select>

            <button type="submit" class="py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500 text-white font-semibold text-sm transition-all">
                Terapkan
            </button>
            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('murid.journal.index') }}" class="py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                    Reset
                </a>
            @endif
        </form>

        <!-- Create Button & Export PDF -->
        <div class="flex items-center gap-3 flex-shrink-0">
            <a href="{{ route('murid.journal.export-pdf') }}" class="py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export PDF
            </a>
            <a href="{{ route('murid.journal.create') }}" class="py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Tambah Jurnal
            </a>
        </div>
    </div>

    <!-- Data Table Card (Bento Style) -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800/80 rounded-2xl shadow-sm overflow-hidden transition-colors">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-950/35 border-b border-slate-200 dark:border-slate-800 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Tanggal Kegiatan</th>
                        <th class="px-6 py-4">Waktu (Mulai - Selesai)</th>
                        <th class="px-6 py-4">Isi Kegiatan Harian</th>
                        <th class="px-6 py-4">Kendala</th>
                        <th class="px-6 py-4">Dokumentasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-sm">
                    @forelse($jurnals as $jurnal)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-slate-900 dark:text-white">
                                {{ $jurnal->tanggal_kegiatan->translatedFormat('d F Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-slate-600 dark:text-slate-400">
                                {{ substr($jurnal->jam_mulai, 0, 5) }} - {{ substr($jurnal->jam_selesai, 0, 5) }} WIB
                            </td>
                            <td class="px-6 py-4 max-w-xs truncate text-slate-700 dark:text-slate-300">
                                {{ $jurnal->deskripsi_kegiatan }}
                            </td>
                            <td class="px-6 py-4 max-w-xxs truncate text-slate-500 dark:text-slate-400">
                                {{ $jurnal->kendala ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <span class="font-medium text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                                    {{ $jurnal->fotos()->count() }} Foto
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($jurnal->status_jurnal === 'disetujui')
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Disetujui
                                    </span>
                                @elseif($jurnal->status_jurnal === 'revisi')
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 dark:bg-rose-950/30 dark:text-rose-400">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full animate-pulse"></span> Perlu Revisi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 dark:bg-amber-950/30 dark:text-amber-400">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span> Menunggu Review
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                <a href="{{ route('murid.journal.show', $jurnal->id) }}" class="inline-flex items-center text-slate-500 hover:text-slate-700 dark:hover:text-white font-medium text-xs">
                                    Detail
                                </a>
                                @if($jurnal->status_jurnal === 'menunggu' || $jurnal->status_jurnal === 'revisi')
                                    <a href="{{ route('murid.journal.edit', $jurnal->id) }}" class="inline-flex items-center text-blue-600 hover:text-blue-500 dark:text-blue-400 font-semibold text-xs">
                                        Ubah
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 dark:text-slate-500">
                                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                <p class="text-sm">Tidak ada jurnal kegiatan harian ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if($jurnals->hasPages())
            <div class="px-6 py-4 bg-slate-50 dark:bg-slate-950/20 border-t border-slate-100 dark:border-slate-800">
                {{ $jurnals->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
