<x-app-layout>
    <x-slot name="header">
        Pengumuman PKL
    </x-slot>

    <!-- MAIN BENTO CONTAINER -->
    <div x-data="{ 
        showAddModal: false,
        showEditModal: false,
        addRole: 'semua',
        editRole: 'semua',
        editData: { id: '', title: '', content: '', target_role: 'semua', target_kelas: '', published_at: '' },
        openEditModal(announcement) {
            this.editData = {
                id: announcement.id,
                title: announcement.title,
                content: announcement.content,
                target_role: announcement.target_role,
                target_kelas: announcement.target_kelas || '',
                published_at: announcement.published_at ? announcement.published_at.split(' ')[0] : ''
            };
            this.editRole = announcement.target_role;
            this.showEditModal = true;
        }
    }" class="space-y-6">

        <!-- Top Controls Grid -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Daftar Pengumuman Sekolah</h3>
                <p class="text-xs text-slate-500 mt-1">Kelola informasi penting mengenai PKL untuk didistribusikan ke guru dan murid.</p>
            </div>
            <button @click="showAddModal = true" class="py-2.5 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs transition-all shadow-md shadow-blue-500/10 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Buat Pengumuman
            </button>
        </div>

        <!-- Announcement Cards Grid -->
        <div class="grid grid-cols-1 gap-4">
            @forelse($announcements as $announcement)
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:shadow-md flex flex-col md:flex-row md:items-start justify-between gap-6">
                    <div class="space-y-3 flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30 px-2.5 py-0.5 rounded-md">
                                Diterbitkan: {{ $announcement->published_at->format('d M Y') }}
                            </span>
                            <span class="text-[10px] font-semibold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-0.5 rounded-md capitalize">
                                Target: {{ $announcement->target_role === 'semua' ? 'Semua Pengguna' : ($announcement->target_role === 'guru' ? 'Guru Pembimbing' : 'Murid (' . ($announcement->target_kelas ?: 'Semua Kelas') . ')') }}
                            </span>
                        </div>
                        <h4 class="font-bold text-lg text-slate-900 dark:text-white leading-snug">{{ $announcement->title }}</h4>
                        <div class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">
                            {{ $announcement->content }}
                        </div>
                    </div>

                    <!-- Actions Panel -->
                    <div class="flex md:flex-col items-center md:items-end justify-end gap-2 flex-shrink-0" x-data="{ deleting: false }">
                        <button @click="openEditModal({{ json_encode($announcement) }})" class="py-2 px-4 w-full md:w-auto rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-blue-600 dark:text-blue-400 font-semibold text-xs transition-colors flex items-center justify-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                        </button>
                        <form action="{{ route('admin.announcement.destroy', $announcement->id) }}" method="POST" @submit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?') && (deleting = true)" class="w-full md:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" :disabled="deleting" class="py-2 px-4 w-full md:w-auto rounded-xl border border-rose-200 dark:border-rose-900 hover:bg-rose-50 dark:hover:bg-rose-950/20 text-rose-600 dark:text-rose-400 font-semibold text-xs transition-all flex items-center justify-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-800 rounded-2xl bg-white dark:bg-slate-900">
                    <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <p class="text-sm font-medium">Belum ada pengumuman PKL yang diterbitkan</p>
                </div>
            @endforelse
        </div>

        @if($announcements->hasPages())
            <div class="mt-6">
                {{ $announcements->links() }}
            </div>
        @endif

        <!-- ========================================== -->
        <!-- MODAL: TAMBAH PENGUMUMAN BARU - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showAddModal = false">
            <div @click.away="showAddModal = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ submitting: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Buat Pengumuman PKL</h3>
                    <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-600"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form action="{{ route('admin.announcement.store') }}" method="POST" @submit="submitting = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="space-y-1.5">
                            <label for="title" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Judul Pengumuman</label>
                            <input type="text" name="title" id="title" required placeholder="Contoh: Jadwal Pengumpulan Laporan PKL" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label for="content" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Isi Pengumuman</label>
                            <textarea name="content" id="content" required placeholder="Tulis rincian informasi di sini..." rows="5" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label for="target_role" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Target Distribusi</label>
                            <select name="target_role" id="target_role" x-model="addRole" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none appearance-none">
                                <option value="semua" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Semua Pengguna</option>
                                <option value="guru" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Hanya Guru Pembimbing</option>
                                <option value="murid" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Hanya Murid PKL</option>
                            </select>
                        </div>

                        <!-- Target Kelas (Hanya tampil jika target murid dipilih) -->
                        <div class="space-y-1.5" x-show="addRole === 'murid'" x-transition>
                            <label for="target_kelas" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Target Kelas Spesifik (Opsional)</label>
                            <select name="target_kelas" id="target_kelas" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none appearance-none">
                                <option value="" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Semua Kelas Murid</option>
                                @foreach($kelases as $kls)
                                    <option value="{{ $kls }}" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">{{ $kls }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="published_at" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Tanggal Publikasi</label>
                            <input type="date" name="published_at" id="published_at" required value="{{ now()->format('Y-m-d') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-2 flex-shrink-0">
                        <button type="button" @click="showAddModal = false" class="py-2 px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">Batal</button>
                        <button type="submit" :disabled="submitting" class="py-2 px-5 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md shadow-blue-500/10">Terbitkan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL: EDIT PENGUMUMAN - RESPONSIVE -->
        <!-- ========================================== -->
        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showEditModal = false">
            <div @click.away="showEditModal = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]" x-data="{ updating: false }">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center flex-shrink-0">
                    <h3 class="font-bold text-slate-900 dark:text-white">Edit Pengumuman PKL</h3>
                    <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-650"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form :action="'{{ route('admin.announcement.update', '__ID__') }}'.replace('__ID__', editData.id)" method="POST" @submit="updating = true" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-4 overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-slate-800">
                        <div class="space-y-1.5">
                            <label for="edit_title" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Judul Pengumuman</label>
                            <input type="text" name="title" id="edit_title" required x-model="editData.title" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_content" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Isi Pengumuman</label>
                            <textarea name="content" id="edit_content" required x-model="editData.content" rows="5" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-650 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_target_role" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Target Distribusi</label>
                            <select name="target_role" id="edit_target_role" x-model="editRole" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none appearance-none">
                                <option value="semua" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Semua Pengguna</option>
                                <option value="guru" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Hanya Guru Pembimbing</option>
                                <option value="murid" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Hanya Murid PKL</option>
                            </select>
                        </div>

                        <!-- Target Kelas (Hanya tampil jika target murid dipilih) -->
                        <div class="space-y-1.5" x-show="editRole === 'murid'" x-transition>
                            <label for="edit_target_kelas" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Target Kelas Spesifik (Opsional)</label>
                            <select name="target_kelas" id="edit_target_kelas" x-model="editData.target_kelas" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none appearance-none">
                                <option value="" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Semua Kelas Murid</option>
                                @foreach($kelases as $kls)
                                    <option value="{{ $kls }}" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">{{ $kls }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_published_at" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 dark:text-slate-400 block mb-1">Tanggal Publikasi</label>
                            <input type="date" name="published_at" id="edit_published_at" required x-model="editData.published_at" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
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
