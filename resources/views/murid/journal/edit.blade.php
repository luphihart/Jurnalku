<x-app-layout>
    <x-slot name="header">
        Ubah Jurnal Kegiatan
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('murid.journal.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 dark:hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke Daftar Jurnal
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden p-6 md:p-8">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Ubah Jurnal Harian (Draf)</h2>

            <!-- Errors alert -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/50 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <div>
                            <p class="text-sm font-semibold text-rose-800 dark:text-rose-400">Harap perbaiki kesalahan berikut:</p>
                            <ul class="mt-2 list-disc list-inside text-xs text-rose-700 dark:text-rose-400 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('murid.journal.update', $jurnal->id) }}" enctype="multipart/form-data"
                  x-data="{ submitted: false, newPhotosCount: 0 }" 
                  @submit="if (!submitted) { submitted = true } else { event.preventDefault() }">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    <!-- Tanggal Kegiatan -->
                    <div>
                        <label for="tanggal_kegiatan" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $jurnal->tanggal_kegiatan->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">
                    </div>

                    <!-- Jam Mulai & Selesai -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="jam_mulai" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', substr($jurnal->jam_mulai, 0, 5)) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">
                        </div>
                        <div>
                            <label for="jam_selesai" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', substr($jurnal->jam_selesai, 0, 5)) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">
                        </div>
                    </div>

                    <!-- Deskripsi Kegiatan -->
                    <div>
                        <label for="deskripsi_kegiatan" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Deskripsi Kegiatan</label>
                        <textarea name="deskripsi_kegiatan" id="deskripsi_kegiatan" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">{{ old('deskripsi_kegiatan', $jurnal->deskripsi_kegiatan) }}</textarea>
                    </div>

                    <!-- Kendala -->
                    <div>
                        <label for="kendala" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Kendala yang Dihadapi (Opsional)</label>
                        <textarea name="kendala" id="kendala" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 text-sm transition-all">{{ old('kendala', $jurnal->kendala) }}</textarea>
                    </div>

                    <!-- Foto Dokumentasi Saat Ini -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Foto Dokumentasi Saat Ini (Centang untuk menghapus)</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($jurnal->fotos as $foto)
                                <div class="relative rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden group aspect-video bg-slate-50 dark:bg-slate-950/20">
                                    <img src="{{ asset('storage/' . $foto->path) }}" class="w-full h-full object-cover">
                                    
                                    <label class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 flex items-center justify-center cursor-pointer transition-opacity">
                                        <input type="checkbox" name="deleted_photos[]" value="{{ $foto->id }}" class="w-5 h-5 rounded text-rose-600 focus:ring-rose-500 border-slate-300">
                                        <span class="ml-2 text-xs font-bold text-white">Hapus Foto</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tambah Foto Baru -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tambah Foto Baru (Maksimal 5 foto gabungan)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 dark:border-slate-800 border-dashed rounded-2xl hover:border-blue-500 dark:hover:border-blue-500 transition-all bg-slate-50/50 dark:bg-slate-950/20">
                            <div class="space-y-2 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-10v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-slate-600 dark:text-slate-400 justify-center">
                                    <label for="new_photos" class="relative cursor-pointer bg-transparent rounded-md font-semibold text-blue-600 hover:text-blue-500 dark:text-blue-400 focus-within:outline-none">
                                        <span>Unggah file foto</span>
                                        <input id="new_photos" name="new_photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" @change="newPhotosCount = $event.target.files.length">
                                    </label>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">JPG, JPEG, PNG, WEBP hingga 5 MB per foto</p>
                                
                                <div x-show="newPhotosCount > 0" class="mt-2 text-xs font-semibold text-blue-600 dark:text-blue-400">
                                    <span x-text="newPhotosCount"></span> file foto dipilih
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
                    <a href="{{ route('murid.journal.index') }}" class="py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-semibold transition-all">
                        Batal
                    </a>
                    
                    <button type="submit" 
                            x-bind:disabled="submitted" 
                            class="py-2.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                        <svg x-show="submitted" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="submitted ? 'Menyimpan...' : 'Perbarui Jurnal'">Perbarui Jurnal</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
