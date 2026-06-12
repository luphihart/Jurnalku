<x-app-layout>
    <x-slot name="header">
        Manajemen Tempat PKL (Perusahaan)
    </x-slot>

    <!-- MAIN BENTO CONTAINER -->
    <div x-data="{ 
        showAddModal: false,
        showEditModal: false,
        editData: { id: '', nama_perusahaan: '', bidang_usaha: '', alamat: '', nama_pembimbing: '', nomor_hp_pembimbing: '' },
        openEditModal(company) {
            this.editData = {
                id: company.id,
                nama_perusahaan: company.nama_perusahaan,
                bidang_usaha: company.bidang_usaha,
                alamat: company.alamat,
                nama_pembimbing: company.nama_pembimbing,
                nomor_hp_pembimbing: company.nomor_hp_pembimbing
            };
            this.showEditModal = true;
        }
    }" class="space-y-6">

        <!-- Top Controls Grid -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
            <!-- Search Form -->
            <form action="{{ route('admin.tempat-pkl.index') }}" method="GET" class="w-full md:w-1/3">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama perusahaan, bidang, pembimbing..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </form>

            <!-- Action Buttons Group -->
            <div class="w-full md:w-auto flex justify-end">
                <button @click="showAddModal = true" class="w-full md:w-auto py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs transition-all shadow-md shadow-blue-500/10 flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Tambah Tempat PKL
                </button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                            <th class="pb-3 pr-4">Nama Perusahaan</th>
                            <th class="pb-3 px-4">Bidang Usaha</th>
                            <th class="pb-3 px-4">Alamat Lengkap</th>
                            <th class="pb-3 px-4">Pembimbing DU/DI</th>
                            <th class="pb-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                        @forelse($tempatPkls as $company)
                            <tr class="text-slate-800 dark:text-slate-200 hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors">
                                <td class="py-4 pr-4 font-bold text-sm text-slate-900 dark:text-white whitespace-nowrap">{{ $company->nama_perusahaan }}</td>
                                <td class="py-4 px-4 text-sm whitespace-nowrap">
                                    <span class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded bg-blue-50 text-blue-600 dark:bg-blue-950/30 dark:text-blue-400">
                                        {{ $company->bidang_usaha }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm max-w-xs truncate" title="{{ $company->alamat }}">{{ $company->alamat }}</td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="font-semibold text-sm">{{ $company->nama_pembimbing }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $company->nomor_hp_pembimbing }}</div>
                                </td>
                                <td class="py-4 pl-4 text-right whitespace-nowrap" x-data="{ deleting: false }">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="openEditModal({{ json_encode($company) }})" class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-blue-600 dark:text-blue-400 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.tempat-pkl.destroy', $company->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin menghapus data tempat PKL ini?') && (deleting = true)">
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
                                <td colspan="5" class="py-8 text-center text-slate-400 dark:text-slate-500">
                                    <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <p class="text-sm font-medium">Belum ada data tempat PKL / Perusahaan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tempatPkls->hasPages())
                <div class="mt-6">
                    {{ $tempatPkls->withQueryString()->links() }}
                </div>
            @endif
        </div>

        <!-- ========================================== -->
        <!-- MODAL: TAMBAH TEMPAT PKL BARU - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showAddModal = false">
            <div @click.away="showAddModal = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ submitting: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Tambah Tempat PKL</h3>
                    <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-605"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form action="{{ route('admin.tempat-pkl.store') }}" method="POST" @submit="submitting = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="space-y-1.5">
                            <label for="nama_perusahaan" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Nama Perusahaan / Instansi</label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" required placeholder="PT Solusi Teknologi Nusantara" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label for="bidang_usaha" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Bidang Usaha</label>
                            <input type="text" name="bidang_usaha" id="bidang_usaha" required placeholder="Teknologi Informasi, Jasa, Manufaktur..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label for="alamat" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Alamat Perusahaan</label>
                            <textarea name="alamat" id="alamat" required placeholder="Alamat lengkap instansi..." rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"></textarea>
                        </div>
                        <div class="space-y-1.5">
                            <label for="nama_pembimbing" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Nama Pembimbing DU/DI</label>
                            <input type="text" name="nama_pembimbing" id="nama_pembimbing" required placeholder="Nama pembimbing lapangan instansi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label for="nomor_hp_pembimbing" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">No HP Pembimbing DU/DI</label>
                            <input type="text" name="nomor_hp_pembimbing" id="nomor_hp_pembimbing" required placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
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
        <!-- MODAL: EDIT TEMPAT PKL - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showEditModal = false">
            <div @click.away="showEditModal = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ updating: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Edit Tempat PKL</h3>
                    <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-605"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form :action="'{{ route('admin.tempat-pkl.update', '__ID__') }}'.replace('__ID__', editData.id)" method="POST" @submit="updating = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="space-y-1.5">
                            <label for="edit_nama_perusahaan" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Nama Perusahaan / Instansi</label>
                            <input type="text" name="nama_perusahaan" id="edit_nama_perusahaan" required x-model="editData.nama_perusahaan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-405 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label for="edit_bidang_usaha" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Bidang Usaha</label>
                            <input type="text" name="bidang_usaha" id="edit_bidang_usaha" required x-model="editData.bidang_usaha" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-405 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label for="edit_alamat" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Alamat Perusahaan</label>
                            <textarea name="alamat" id="edit_alamat" required x-model="editData.alamat" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-405 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"></textarea>
                        </div>
                        <div class="space-y-1.5">
                            <label for="edit_nama_pembimbing" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Nama Pembimbing DU/DI</label>
                            <input type="text" name="nama_pembimbing" id="edit_nama_pembimbing" required x-model="editData.nama_pembimbing" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-405 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label for="edit_nomor_hp_pembimbing" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">No HP Pembimbing DU/DI</label>
                            <input type="text" name="nomor_hp_pembimbing" id="edit_nomor_hp_pembimbing" required x-model="editData.nomor_hp_pembimbing" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-405 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-2 flex-shrink-0">
                        <button type="button" @click="showEditModal = false" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" :disabled="updating" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md shadow-blue-500/10">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
