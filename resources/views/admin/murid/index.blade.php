<x-app-layout>
    <x-slot name="header">
        Manajemen Murid PKL
    </x-slot>

    <!-- MAIN BENTO CONTAINER -->
    <div x-data="{ 
        showAddModal: false,
        showEditModal: false,
        showImportModal: false,
        showResetModal: false,
        editData: { id: '', nis: '', name: '', email: '', phone: '', kelas: '', jurusan: '', guru_id: '', tempat_pkl_id: '', tgl_mulai_pkl: '', tgl_selesai_pkl: '', status_pkl: 'belum' },
        resetUser: { id: '', name: '', email: '' },
        resetMethod: 'auto',
        manualPassword: '',
        openEditModal(murid) {
            this.editData = {
                id: murid.id,
                nis: murid.nis,
                name: murid.user.name,
                email: murid.user.email,
                phone: murid.user.phone || '',
                kelas: murid.kelas,
                jurusan: murid.jurusan,
                guru_id: murid.guru_id || '',
                tempat_pkl_id: murid.tempat_pkl_id || '',
                tgl_mulai_pkl: murid.tgl_mulai_pkl ? murid.tgl_mulai_pkl.split('T')[0] : '',
                tgl_selesai_pkl: murid.tgl_selesai_pkl ? murid.tgl_selesai_pkl.split('T')[0] : '',
                status_pkl: murid.status_pkl
            };
            this.showEditModal = true;
        },
        openResetModal(murid) {
            this.resetUser = { id: murid.user.id, name: murid.user.name, email: murid.user.email };
            this.resetMethod = 'auto';
            this.manualPassword = '';
            this.showResetModal = true;
        }
    }" class="space-y-6">

        <!-- Top Controls & Filters Grid -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <form action="{{ route('admin.murid.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4 items-end justify-between">
                
                <!-- Search -->
                <div class="w-full lg:w-1/3 space-y-1.5">
                    <label for="search" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pencarian Murid</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari NIS, nama, kelas, jurusan..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Filter Status PKL -->
                <div class="w-full sm:w-1/2 lg:w-1/5 space-y-1.5">
                    <label for="status_pkl" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Status PKL</label>
                    <select name="status_pkl" id="status_pkl" onchange="this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="belum" {{ request('status_pkl') === 'belum' ? 'selected' : '' }}>Belum PKL</option>
                        <option value="aktif" {{ request('status_pkl') === 'aktif' ? 'selected' : '' }}>Aktif PKL</option>
                        <option value="selesai" {{ request('status_pkl') === 'selesai' ? 'selected' : '' }}>Selesai PKL</option>
                    </select>
                </div>

                <!-- Filter Kelas -->
                <div class="w-full sm:w-1/2 lg:w-1/5 space-y-1.5">
                    <label for="kelas" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Kelas</label>
                    <select name="kelas" id="kelas" onchange="this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">Semua Kelas</option>
                        @foreach($kelases as $kls)
                            <option value="{{ $kls }}" {{ request('kelas') === $kls ? 'selected' : '' }}>{{ $kls }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Button Group -->
                <div class="w-full lg:w-auto flex gap-2">
                    <button type="submit" class="w-full lg:w-auto py-2 px-5 rounded-xl bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 text-white font-semibold text-xs transition-colors flex items-center justify-center gap-1">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'status_pkl', 'kelas']))
                        <a href="{{ route('admin.murid.index') }}" class="w-full lg:w-auto py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-center text-xs font-semibold hover:bg-slate-100 transition-colors flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-2 justify-end">
                <button @click="showImportModal = true" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs transition-colors flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg> Import Excel
                </button>
                <a href="{{ route('admin.murid.export') }}" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs transition-colors flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Export Excel
                </a>
                <button @click="showAddModal = true" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs transition-all shadow-md shadow-blue-500/10 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Tambah Murid
                </button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                            <th class="pb-3 pr-4">NIS</th>
                            <th class="pb-3 px-4">Nama Murid</th>
                            <th class="pb-3 px-4">Kelas & Jurusan</th>
                            <th class="pb-3 px-4">Tempat PKL</th>
                            <th class="pb-3 px-4">Guru Pembimbing</th>
                            <th class="pb-3 px-4">Status PKL</th>
                            <th class="pb-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                        @forelse($murids as $murid)
                            <tr class="text-slate-800 dark:text-slate-200 hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors">
                                <td class="py-4 pr-4 whitespace-nowrap">
                                    <span class="font-mono text-sm bg-slate-100 dark:bg-slate-800 px-2.5 py-0.5 rounded">
                                        {{ $murid->nis }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-bold text-sm text-slate-900 dark:text-white">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $murid->user->name }}</span>
                                        @if($murid->user->is_active)
                                            <span class="inline-flex items-center text-[10px] font-semibold px-2 py-0.5 bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400 rounded">Aktif</span>
                                        @else
                                            <span class="inline-flex items-center text-[10px] font-semibold px-2 py-0.5 bg-rose-50 text-rose-600 dark:bg-rose-950/30 dark:text-rose-400 rounded">Nonaktif</span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-slate-550 dark:text-slate-400 font-normal mt-0.5">{{ $murid->user->email }}</div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold">{{ $murid->kelas }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $murid->jurusan }}</div>
                                </td>
                                <td class="py-4 px-4 text-sm max-w-[150px] truncate">
                                    @if($murid->tempatPkl)
                                        {{ $murid->tempatPkl->nama_perusahaan }}
                                    @else
                                        <span class="text-slate-550 dark:text-slate-400 italic">Belum PKL</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-sm max-w-[150px] truncate">
                                    @if($murid->guru)
                                        {{ $murid->guru->user->name }}
                                    @else
                                        <span class="text-slate-550 dark:text-slate-400 italic">Belum Ditunjuk</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($murid->status_pkl === 'aktif')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold rounded bg-emerald-50 text-emerald-600 dark:bg-emerald-950/30 dark:text-emerald-400">
                                            Aktif
                                        </span>
                                    @elseif($murid->status_pkl === 'selesai')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold rounded bg-blue-50 text-blue-600 dark:bg-blue-950/30 dark:text-blue-400">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold rounded bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 pl-4 text-right whitespace-nowrap" x-data="{ deleting: false }">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Reset Password Button -->
                                        <button @click="openResetModal({{ json_encode($murid) }})" class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-indigo-600 dark:text-indigo-400 transition-colors" title="Reset Password">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/></svg>
                                        </button>
                                        
                                        <!-- Toggle Status Account Form -->
                                        <form action="{{ route('admin.reset-password.toggle', $murid->user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 transition-colors" title="{{ $murid->user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                @if($murid->user->is_active)
                                                    <!-- Suspend icon -->
                                                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                @else
                                                    <!-- Active icon -->
                                                    <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                @endif
                                            </button>
                                        </form>

                                        <button @click="openEditModal({{ json_encode($murid) }})" class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-blue-600 dark:text-blue-400 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.murid.destroy', $murid->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin menghapus data murid ini? Akun user juga akan terhapus.') && (deleting = true)" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" :disabled="deleting" class="p-2 rounded-lg border border-rose-200 dark:border-rose-900 hover:bg-rose-50 dark:hover:bg-rose-950/20 text-rose-600 dark:text-rose-400 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 dark:text-slate-500">
                                    <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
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
        <!-- MODAL: TAMBAH MURID BARU - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showAddModal = false">
            <div @click.away="showAddModal = false" class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ submitting: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Tambah Murid Baru</h3>
                    <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-655"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form action="{{ route('admin.murid.store') }}" method="POST" @submit="submitting = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="nis" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">NIS (Nomor Induk Siswa)</label>
                                <input type="text" name="nis" id="nis" required placeholder="NIS untuk password default" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="name" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" required placeholder="Nama lengkap siswa" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="email" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Email</label>
                                <input type="email" name="email" id="email" required placeholder="siswa@sekolah.sch.id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="phone" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">No HP</label>
                                <input type="text" name="phone" id="phone" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="kelas_add" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Kelas</label>
                                <input type="text" name="kelas" id="kelas_add" required placeholder="XII RPL 1" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="jurusan_add" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Jurusan</label>
                                <input type="text" name="jurusan" id="jurusan_add" required placeholder="Rekayasa Perangkat Lunak" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="tgl_mulai_pkl_add" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Tanggal Mulai PKL</label>
                                <input type="date" name="tgl_mulai_pkl" id="tgl_mulai_pkl_add" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="tgl_selesai_pkl_add" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Tanggal Selesai PKL</label>
                                <input type="date" name="tgl_selesai_pkl" id="tgl_selesai_pkl_add" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="status_pkl_add" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Status Keaktifan PKL</label>
                            <select name="status_pkl" id="status_pkl_add" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                                <option value="belum">Belum Berangkat PKL</option>
                                <option value="aktif">Aktif PKL (Di Industri)</option>
                                <option value="selesai">Selesai PKL</option>
                            </select>
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-2 flex-shrink-0">
                        <button type="button" @click="showAddModal = false" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" :disabled="submitting" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md shadow-blue-500/10">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL: EDIT MURID - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showEditModal = false">
            <div @click.away="showEditModal = false" class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ updating: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Edit Data Murid</h3>
                    <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-655"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form :action="'{{ route('admin.murid.update', '__ID__') }}'.replace('__ID__', editData.id)" method="POST" @submit="updating = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="edit_nis" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">NIS (Nomor Induk Siswa)</label>
                                <input type="text" name="nis" id="edit_nis" required x-model="editData.nis" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="edit_name" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="edit_name" required x-model="editData.name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="edit_email" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Email</label>
                                <input type="email" name="email" id="edit_email" required x-model="editData.email" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="edit_phone" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">No HP</label>
                                <input type="text" name="phone" id="edit_phone" x-model="editData.phone" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="edit_kelas" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Kelas</label>
                                <input type="text" name="kelas" id="edit_kelas" required x-model="editData.kelas" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="edit_jurusan" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Jurusan</label>
                                <input type="text" name="jurusan" id="edit_jurusan" required x-model="editData.jurusan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="edit_tgl_mulai" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Tanggal Mulai PKL</label>
                                <input type="date" name="tgl_mulai_pkl" id="edit_tgl_mulai" required x-model="editData.tgl_mulai_pkl" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label for="edit_tgl_selesai" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Tanggal Selesai PKL</label>
                                <input type="date" name="tgl_selesai_pkl" id="edit_tgl_selesai" required x-model="editData.tgl_selesai_pkl" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_status_pkl" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Status Keaktifan PKL</label>
                            <select name="status_pkl" id="edit_status_pkl" required x-model="editData.status_pkl" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                                <option value="belum">Belum Berangkat PKL</option>
                                <option value="aktif">Aktif PKL (Di Industri)</option>
                                <option value="selesai">Selesai PKL</option>
                            </select>
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-2 flex-shrink-0">
                        <button type="button" @click="showEditModal = false" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" :disabled="updating" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md shadow-blue-500/10">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL: IMPORT EXCEL - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showImportModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showImportModal = false">
            <div @click.away="showImportModal = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ importing: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Import Murid dari Excel</h3>
                    <button @click="showImportModal = false" class="text-slate-400 hover:text-slate-605"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form action="{{ route('admin.murid.import') }}" method="POST" enctype="multipart/form-data" @submit="importing = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Pilih file spreadsheet Excel Anda (`.xlsx` atau `.xls`). Format file harus memiliki kolom header berikut secara berurutan: **NIS**, **Nama**, **Email**, **No HP**, **Kelas**, **Jurusan**, **Tanggal Mulai PKL (YYYY-MM-DD)**, **Tanggal Selesai PKL (YYYY-MM-DD)**.</p>
                        <div class="p-3 bg-blue-50 dark:bg-blue-950/20 rounded-xl flex items-center justify-between border border-blue-100 dark:border-blue-900/30">
                            <span class="text-xs text-blue-700 dark:text-blue-400 font-medium">Gunakan template format standar:</span>
                            <a href="{{ route('admin.murid.template') }}" class="py-1.5 px-3 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-semibold text-[10px] transition-colors flex items-center gap-1 shadow-sm">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Download Template
                            </a>
                        </div>
                        
                        <div class="space-y-1.5">
                            <label for="import_file_m" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">File Spreadsheet</label>
                            <input type="file" name="file" id="import_file_m" required accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel, text/csv" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 cursor-pointer">
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-2 flex-shrink-0">
                        <button type="button" @click="showImportModal = false" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" :disabled="importing" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md shadow-blue-500/10">Import</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL: RESET PASSWORD PENGGUNA - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showResetModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showResetModal = false">
            <div @click.away="showResetModal = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ resetting: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Reset Password</h3>
                    <button @click="showResetModal = false" class="text-slate-400 hover:text-slate-650"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form :action="'{{ route('admin.reset-password.reset', '__ID__') }}'.replace('__ID__', resetUser.id)" method="POST" @submit="resetting = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800/80 flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-950/30 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-indigo-550" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="truncate">
                                <h4 class="font-bold text-sm text-slate-900 dark:text-white mt-0.5" x-text="resetUser.name"></h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400" x-text="resetUser.email"></p>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Metode Reset</label>
                            <div class="flex gap-4">
                                <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                                    <input type="radio" name="method" value="auto" x-model="resetMethod" class="text-blue-600 focus:ring-blue-500 dark:bg-slate-950 dark:border-slate-800">
                                    <span>Otomatis (Acak)</span>
                                </label>
                                <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                                    <input type="radio" name="method" value="manual" x-model="resetMethod" class="text-blue-600 focus:ring-blue-500 dark:bg-slate-950 dark:border-slate-800">
                                    <span>Ketik Manual</span>
                                </label>
                            </div>
                        </div>

                        <!-- Input Password Manual -->
                        <div class="space-y-1.5" x-show="resetMethod === 'manual'" x-transition>
                            <label for="manual_password_m" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-555 dark:text-slate-400 block mb-1">Password Baru</label>
                            <input type="password" name="password" id="manual_password_m" x-model="manualPassword" :required="resetMethod === 'manual'" placeholder="Min 8 karakter, kombinasi huruf & angka" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-405 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-2 flex-shrink-0">
                        <button type="button" @click="showResetModal = false" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" :disabled="resetting" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md shadow-blue-500/10">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
</x-app-layout>
