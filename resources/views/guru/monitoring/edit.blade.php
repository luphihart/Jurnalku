<x-app-layout>
    <x-slot name="header">
        Edit Kunjungan Monitoring
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('guru.monitoring.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke Riwayat
        </a>
    </div>

    <div class="max-w-4xl p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm" 
         x-data="{ 
             submitted: false,
             selectedTempatPkl: '{{ old('tempat_pkl_id', $monitoring->tempat_pkl_id) }}',
             murids: {{ $murids->map(fn($m) => ['id' => $m->id, 'name' => $m->user->name, 'nis' => $m->nis, 'tempat_pkl_id' => $m->tempat_pkl_id])->toJson() }},
             selectedMurids: {{ json_encode(old('murid_ids', $selectedMuridIds)) }},
             autoSelectMurids() {
                 this.selectedMurids = [];
                 if (this.selectedTempatPkl) {
                     this.murids.forEach(m => {
                         if (m.tempat_pkl_id == this.selectedTempatPkl) {
                             this.selectedMurids.push(m.id);
                         }
                     });
                 }
             }
         }">
        <h3 class="font-bold text-base text-slate-900 dark:text-white mb-6">Form Edit Catatan Monitoring</h3>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 text-sm rounded-xl space-y-1">
                <p class="font-bold">Periksa input Anda:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guru.monitoring.update', $monitoring->id) }}" method="POST" enctype="multipart/form-data" @submit="submitted = true">
            @csrf
            @method('PUT')

            <!-- Form Grid -->
            <div class="space-y-6">
                
                <!-- Pilih Tempat PKL (DU/DI) -->
                <div class="space-y-1.5">
                    <label for="tempat_pkl_id" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tempat PKL (DU/DI)</label>
                    <select name="tempat_pkl_id" id="tempat_pkl_id" x-model="selectedTempatPkl" required class="w-full py-2.5 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">-- Pilih Tempat Perusahaan PKL --</option>
                        @foreach($tempatPkls as $company)
                            <option value="{{ $company->id }}">
                                {{ $company->nama_perusahaan }} (Pembimbing DU/DI: {{ $company->nama_pembimbing }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Kunjungan -->
                <div class="space-y-1.5">
                    <label for="tanggal_kunjungan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $monitoring->tanggal_kunjungan->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Murid yang Dikunjungi (Checkbox List) -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Murid yang Dikunjungi</label>
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-slate-400">Pilih siswa bimbingan Anda yang dikunjungi pada kunjungan ini.</p>
                        <button type="button" @click="autoSelectMurids()" class="text-xs text-blue-600 hover:text-blue-500 font-semibold">Sorot Berdasarkan Perusahaan</button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-2">
                        @forelse($murids as $student)
                            <label :class="{ 
                                       'border-blue-500 bg-blue-50/20 dark:bg-blue-950/20 ring-1 ring-blue-500': selectedMurids.includes({{ $student->id }}),
                                       'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 hover:bg-slate-100/50 dark:hover:bg-slate-800/50': !selectedMurids.includes({{ $student->id }})
                                   }" 
                                   class="p-4 rounded-xl border flex items-start gap-3 cursor-pointer transition-all">
                                <input type="checkbox" name="murid_ids[]" value="{{ $student->id }}" x-model="selectedMurids" class="mt-1 rounded text-blue-600 focus:ring-blue-500 dark:bg-slate-900 dark:border-slate-700">
                                <div>
                                    <div class="font-bold text-sm text-slate-900 dark:text-white">{{ $student->user->name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">NIS. {{ $student->nis }} ({{ $student->kelas }})</div>
                                    <div class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 mt-1">
                                        {{ $student->tempatPkl ? $student->tempatPkl->nama_perusahaan : 'Belum Ditempatkan' }}
                                    </div>
                                </div>
                            </label>
                        @empty
                            <div class="col-span-2 py-6 text-center text-slate-400 dark:text-slate-500 border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl">
                                Belum ada siswa bimbingan yang aktif.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Catatan Temuan Monitoring -->
                <div class="space-y-1.5">
                    <label for="catatan_monitoring" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Hasil Monitoring / Catatan Temuan</label>
                    <textarea name="catatan_monitoring" id="catatan_monitoring" rows="6" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('catatan_monitoring', $monitoring->catatan_monitoring) }}</textarea>
                </div>

                <!-- Kelola Foto Dokumentasi Saat Ini -->
                @if($monitoring->fotos->count() > 0)
                    <div class="space-y-3">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Dokumentasi Foto Sekarang (Centang untuk Hapus)</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                            @foreach($monitoring->fotos as $foto)
                                <div class="relative rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden bg-slate-950/10">
                                    <img src="{{ asset('storage/' . $foto->path) }}" class="w-full h-24 object-cover">
                                    <label class="absolute inset-0 bg-slate-950/60 flex items-center justify-center cursor-pointer transition-opacity opacity-0 hover:opacity-100">
                                        <input type="checkbox" name="deleted_photos[]" value="{{ $foto->id }}" class="rounded text-rose-500 focus:ring-rose-400">
                                        <span class="text-xs text-white font-bold ml-1.5">Hapus</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tambah Foto Baru -->
                <div class="space-y-2" x-data="{ filesCount: 0 }">
                    <label for="new_photos" class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Tambah Foto Dokumentasi Baru (Maksimal total 5 foto)</label>
                    <input type="file" name="new_photos[]" id="new_photos" multiple accept="image/*" @change="filesCount = $event.target.files.length" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 dark:file:bg-purple-950/40 file:text-purple-600 dark:file:text-purple-400 hover:file:bg-purple-100 dark:hover:file:bg-purple-900/40 cursor-pointer">
                    <p class="text-xs text-slate-400">Format: JPG, JPEG, PNG, WEBP. Maks: 5 MB per foto. Foto baru akan dikompresi & diberi watermark secara otomatis.</p>
                </div>

            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3">
                <a href="{{ route('guru.monitoring.index') }}" class="py-2.5 px-5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm transition-all">
                    Batal
                </a>
                <button type="submit" :disabled="submitted" class="py-2.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white font-semibold text-sm transition-all shadow-lg shadow-blue-500/10 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Simpan Perubahan Laporan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
