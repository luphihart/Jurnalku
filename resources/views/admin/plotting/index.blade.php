<x-app-layout>
    <x-slot name="header">
        Plotting Penempatan PKL
    </x-slot>

    <!-- MAIN BENTO CONTAINER -->
    <div x-data="{ 
        showPlotModal: false,
        selectedMurids: [],
        selectAll: false,
        filterKelas: '',
        searchSiswa: '',
        tempatPklId: '',
        guruId: '',
        tglMulai: '{{ now()->format("Y-m-d") }}',
        tglSelesai: '{{ now()->addMonths(6)->format("Y-m-d") }}',
        
        unplottedSiswa: [
            @foreach($unplottedMurids as $m)
            {
                id: {{ $m->id }},
                name: '{{ addslashes($m->user->name) }}',
                nis: '{{ $m->nis }}',
                kelas: '{{ $m->kelas }}'
            },
            @endforeach
        ],
        allSiswa: [],
        init() {
            this.allSiswa = [...this.unplottedSiswa];
        },
        get filteredSiswa() {
            return this.allSiswa.filter(s => {
                const matchKelas = this.filterKelas === '' || s.kelas === this.filterKelas;
                const matchSearch = this.searchSiswa === '' || 
                    s.name.toLowerCase().includes(this.searchSiswa.toLowerCase()) ||
                    s.nis.toLowerCase().includes(this.searchSiswa.toLowerCase());
                return matchKelas && matchSearch;
            });
        },
        pilihSemua() {
            const visibleIds = this.filteredSiswa.map(s => s.id);
            this.selectedMurids = [...new Set([...this.selectedMurids, ...visibleIds])];
        },
        hapusPilihan() {
            const visibleIds = this.filteredSiswa.map(s => s.id);
            this.selectedMurids = this.selectedMurids.filter(id => !visibleIds.includes(id));
        },
        openNewPlotting() {
            this.allSiswa = [...this.unplottedSiswa];
            this.selectedMurids = [];
            this.filterKelas = '';
            this.searchSiswa = '';
            this.tempatPklId = '';
            this.guruId = '';
            this.tglMulai = '{{ now()->format("Y-m-d") }}';
            this.tglSelesai = '{{ now()->addMonths(6)->format("Y-m-d") }}';
            this.showPlotModal = true;
        },
        openPlotModal(murid) {
            this.allSiswa = [{
                id: murid.id,
                name: murid.user ? murid.user.name : (murid.name || ''),
                nis: murid.nis,
                kelas: murid.kelas
            }];
            this.selectedMurids = [murid.id];
            this.filterKelas = '';
            this.searchSiswa = '';
            this.tempatPklId = murid.tempat_pkl_id || '';
            this.guruId = murid.guru_id || '';
            this.tglMulai = murid.tgl_mulai_pkl ? murid.tgl_mulai_pkl.split(' ')[0] : '{{ now()->format("Y-m-d") }}';
            this.tglSelesai = murid.tgl_selesai_pkl ? murid.tgl_selesai_pkl.split(' ')[0] : '{{ now()->addMonths(6)->format("Y-m-d") }}';
            this.showPlotModal = true;
        }
    }" class="space-y-6">

        <!-- Top Controls & Filters Grid -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
            <!-- Search Form -->
            <form action="{{ route('admin.plotting.index') }}" method="GET" class="w-full md:w-1/3">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa / perusahaan..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition-all">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </form>

            <!-- Action Buttons Group -->
            <div class="w-full md:w-auto flex gap-2 justify-end">
                @if(request()->filled('search'))
                    <a href="{{ route('admin.plotting.index') }}" class="py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-center text-xs font-semibold hover:bg-slate-100 transition-colors flex items-center justify-center">
                        Reset
                    </a>
                @endif
                <button type="button" @click="openNewPlotting()" class="py-2.5 px-5 rounded-xl bg-[#34d399] hover:bg-[#10b981] text-slate-950 font-bold text-xs transition-all shadow-md shadow-emerald-500/10 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Plotting Siswa Baru</span>
                </button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                            <th class="pb-3 pr-4">Siswa</th>
                            <th class="pb-3 px-4">Lokasi PKL (DUDI)</th>
                            <th class="pb-3 px-4">Guru Pembimbing</th>
                            <th class="pb-3 px-4">Periode Tanggal</th>
                            <th class="pb-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                        @forelse($murids as $murid)
                            <tr class="text-slate-800 dark:text-slate-200 hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors">
                                <td class="py-4 pr-4">
                                    <div class="font-bold text-sm text-slate-900 dark:text-white">
                                        {{ $murid->user->name }}
                                    </div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        NIS. {{ $murid->nis }} • {{ $murid->kelas }}
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($murid->tempatPkl)
                                        <div class="flex items-center gap-2 text-sm">
                                            <!-- Map pin icon -->
                                            <svg class="w-4 h-4 text-[#34d399] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span class="text-slate-800 dark:text-slate-200 font-semibold">{{ $murid->tempatPkl->nama_perusahaan }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500 italic text-sm">Belum Ditempatkan</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($murid->guru)
                                        <div class="flex items-center gap-2 text-sm">
                                            <!-- User outline icon -->
                                            <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span class="text-slate-800 dark:text-slate-200 font-semibold">{{ $murid->guru->user->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500 italic text-sm">Belum Ditunjuk</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-sm font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">
                                    @if($murid->tgl_mulai_pkl && $murid->tgl_selesai_pkl)
                                        {{ $murid->tgl_mulai_pkl->translatedFormat('j M Y') }} s.d. {{ $murid->tgl_selesai_pkl->translatedFormat('j M Y') }}
                                    @else
                                        <span class="text-slate-400 dark:text-slate-500 italic font-normal">Belum Diatur</span>
                                    @endif
                                </td>
                                <td class="py-4 pl-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="openPlotModal({{ json_encode($murid) }})" class="p-2 rounded-full border border-emerald-500/35 hover:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 transition-all" title="Atur Plotting">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.plotting.destroy', $murid->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin menghapus penempatan murid ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-full border border-rose-500/35 hover:bg-rose-500/10 text-rose-600 dark:text-rose-400 transition-all" title="Hapus Penempatan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-555 dark:text-slate-450">
                                    <svg class="w-12 h-12 mx-auto text-slate-350 dark:text-slate-650 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
                                    <p class="text-sm font-medium">Belum ada data murid PKL</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($murids->hasPages())
                <div class="mt-6">
                    {{ $murids->withQueryString()->links() }}
                </div>
            @endif
        </div>

        <!-- ========================================== -->
        <!-- MODAL: PLOTTING SISWA PKL - SCREENSHOT STYLE -->
        <!-- ========================================== -->
        <div x-show="showPlotModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showPlotModal = false">
            <div @click.away="showPlotModal = false" class="w-full max-w-md bg-[#111827] text-white rounded-2xl shadow-2xl border border-slate-800 flex flex-col max-h-[95vh]" x-data="{ submitting: false }">
                <!-- Header -->
                <div class="px-6 py-4 border-b border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-lg text-white">Plotting Siswa PKL</h3>
                    <button @click="showPlotModal = false" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <!-- Form -->
                <form action="{{ route('admin.plotting.bulk') }}" method="POST" @submit="submitting = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <!-- Hidden field to hold selected student IDs -->
                    <input type="hidden" name="student_ids" :value="selectedMurids.join(',')">

                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <!-- Filters: Filter Kelas & Cari Siswa -->
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Filter Kelas -->
                            <div class="space-y-1">
                                <label for="modal_filter_kelas" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1">Filter Kelas</label>
                                <select id="modal_filter_kelas" x-model="filterKelas" class="w-full px-3 py-2 rounded-lg border border-slate-800 bg-[#0f172a] text-slate-300 text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
                                    <option value="">-- Semua Kelas --</option>
                                    @foreach($kelases as $kls)
                                        <option value="{{ $kls }}">{{ $kls }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Cari Siswa -->
                            <div class="space-y-1">
                                <label for="modal_search_siswa" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1">Cari Siswa</label>
                                <div class="relative">
                                    <input type="text" id="modal_search_siswa" x-model="searchSiswa" placeholder="Cari nama / NIS..." class="w-full pl-8 pr-3 py-2 rounded-lg border border-slate-800 bg-[#0f172a] text-slate-300 placeholder-slate-500 text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-500">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pilih Siswa Section -->
                        <div class="space-y-1">
                            <div class="flex justify-between items-center">
                                <label class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Pilih Siswa *</label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="pilihSemua()" class="text-[10px] font-semibold text-emerald-400 hover:text-emerald-350 transition-colors">Pilih Semua</button>
                                    <span class="text-[10px] text-slate-600">•</span>
                                    <button type="button" @click="hapusPilihan()" class="text-[10px] font-semibold text-rose-450 hover:text-rose-350 transition-colors">Hapus Pilihan</button>
                                </div>
                            </div>
                            <!-- Box Container List -->
                            <div class="w-full bg-[#0f172a] border border-slate-800 rounded-xl p-3 h-40 overflow-y-auto space-y-1 scrollbar-thin scrollbar-thumb-slate-800">
                                <template x-for="siswa in filteredSiswa" :key="siswa.id">
                                    <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-850/60 cursor-pointer transition-colors">
                                        <input type="checkbox" :value="siswa.id" x-model="selectedMurids" class="rounded border-slate-800 bg-[#0b0f19] text-emerald-500 focus:ring-emerald-500/20 focus:ring-offset-0 transition-all">
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-xs font-semibold text-slate-200 truncate" x-text="siswa.name"></span>
                                            <span class="text-[10px] text-slate-400" x-text="'NIS. ' + siswa.nis + ' • ' + siswa.kelas"></span>
                                        </div>
                                    </label>
                                </template>
                                <div x-show="filteredSiswa.length === 0" class="py-10 text-center text-slate-500 text-xs">
                                    Tidak ada siswa (belum di-plotting) yang cocok.
                                </div>
                            </div>
                            <!-- Terpilih Count Label -->
                            <div class="flex justify-end mt-1">
                                <span class="text-[10px] text-slate-500">Terpilih: <span class="font-bold text-emerald-400" x-text="selectedMurids.length"></span> siswa</span>
                            </div>
                        </div>

                        <!-- Lokasi Industri (DUDI) -->
                        <div class="space-y-1">
                            <label for="bulk_tempat_pkl_id" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1">Lokasi Industri (DUDI) *</label>
                            <select name="tempat_pkl_id" id="bulk_tempat_pkl_id" x-model="tempatPklId" required class="w-full px-4 py-2.5 rounded-xl border border-slate-800 bg-[#0f172a] text-slate-200 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
                                <option value="">-- Pilih Industri --</option>
                                @foreach($tempatPkls as $t)
                                    <option value="{{ $t->id }}">{{ $t->nama_perusahaan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Guru Pembimbing Sekolah -->
                        <div class="space-y-1">
                            <label for="bulk_guru_id" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1">Guru Pembimbing Sekolah *</label>
                            <select name="guru_id" id="bulk_guru_id" x-model="guruId" required class="w-full px-4 py-2.5 rounded-xl border border-slate-800 bg-[#0f172a] text-slate-200 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $g)
                                    <option value="{{ $g->id }}">{{ $g->user->name }} (NIP. {{ $g->nip }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tanggal Mulai & Tanggal Selesai -->
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Tanggal Mulai -->
                            <div class="space-y-1">
                                <label for="bulk_tgl_mulai_pkl" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1">Tanggal Mulai *</label>
                                <input type="date" name="tgl_mulai_pkl" id="bulk_tgl_mulai_pkl" required x-model="tglMulai" class="w-full px-4 py-2 rounded-xl border border-slate-800 bg-[#0f172a] text-slate-200 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
                            </div>
                            
                            <!-- Tanggal Selesai -->
                            <div class="space-y-1">
                                <label for="bulk_tgl_selesai_pkl" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-1">Tanggal Selesai *</label>
                                <input type="date" name="tgl_selesai_pkl" id="bulk_tgl_selesai_pkl" required x-model="tglSelesai" class="w-full px-4 py-2 rounded-xl border border-slate-800 bg-[#0f172a] text-slate-200 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Footer / Action Button -->
                    <div class="px-6 py-4 border-t border-slate-800 flex-shrink-0">
                        <button type="submit" :disabled="submitting || selectedMurids.length === 0" class="w-full py-3 bg-[#34d399] hover:bg-[#2ecc71] disabled:opacity-50 disabled:cursor-not-allowed text-slate-900 font-bold text-sm rounded-xl transition-all shadow-lg shadow-emerald-500/10">
                            Simpan Plotting
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
