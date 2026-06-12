<x-app-layout>
    <x-slot name="header">
        Riwayat Kunjungan Monitoring
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Jurnal Kunjungan Industri</h3>
            <p class="text-xs text-slate-500 mt-1">Daftar pencatatan dan dokumentasi kunjungan pembimbing ke tempat PKL siswa.</p>
        </div>
        <a href="{{ route('guru.monitoring.create') }}" class="py-2.5 px-4 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-sm shadow-lg shadow-purple-500/10 hover:shadow-purple-500/20 transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Tambah Kunjungan Baru
        </a>
    </div>

    <!-- Riwayat Kunjungan Card List -->
    <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 text-xs font-semibold uppercase tracking-wider">
                        <th class="pb-3 pr-4">Tanggal</th>
                        <th class="pb-3 px-4">Tempat / Perusahaan PKL</th>
                        <th class="pb-3 px-4">Murid yang Dikunjungi</th>
                        <th class="pb-3 px-4">Catatan Ringkas</th>
                        <th class="pb-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($monitorings as $monitoring)
                        <tr class="text-slate-800 dark:text-slate-200 hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors">
                            <td class="py-4 pr-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-slate-900 dark:text-white bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">
                                    {{ $monitoring->tanggal_kunjungan->format('d M Y') }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-sm text-slate-900 dark:text-white">
                                    {{ $monitoring->tempatPkl->nama_perusahaan }}
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    DI/DU: {{ $monitoring->tempatPkl->nama_pembimbing }} ({{ $monitoring->tempatPkl->bidang_usaha }})
                                </div>
                            </td>
                            <td class="py-4 px-4 max-w-xs">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($monitoring->monitoringMurids as $mm)
                                        <span class="inline-block text-[10px] font-semibold bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400 px-2 py-0.5 rounded">
                                            {{ $mm->murid->user->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-4 max-w-sm">
                                <p class="text-sm line-clamp-2 leading-relaxed">{{ $monitoring->catatan_monitoring }}</p>
                            </td>
                            <td class="py-4 pl-4 text-right whitespace-nowrap" x-data="{ deleting: false }">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('guru.monitoring.print', $monitoring->id) }}" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 transition-colors" title="Cetak PDF Kunjungan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>
                                    <a href="{{ route('guru.monitoring.edit', $monitoring->id) }}" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-blue-600 dark:text-blue-400 transition-colors" title="Edit Kunjungan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('guru.monitoring.destroy', $monitoring->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin menghapus catatan monitoring ini beserta fotonya?') && (deleting = true)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" :disabled="deleting" class="p-2 rounded-xl border border-rose-200 dark:border-rose-900 hover:bg-rose-50 dark:hover:bg-rose-950/20 text-rose-600 dark:text-rose-400 transition-colors" title="Hapus Kunjungan">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 dark:text-slate-500">
                                <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <p class="text-sm font-medium">Belum ada kunjungan monitoring yang dicatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($monitorings->hasPages())
            <div class="mt-6">
                {{ $monitorings->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
