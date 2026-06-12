<x-app-layout>
    <x-slot name="header">
        Catat Kunjungan Monitoring
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('guru.monitoring.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke Riwayat
        </a>
    </div>

    <div class="max-w-4xl p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm" 
         x-data="{ 
             submitted: false,
             selectedTempatPkl: '',
             murids: {{ $murids->map(fn($m) => ['id' => $m->id, 'name' => $m->user->name, 'nis' => $m->nis, 'tempat_pkl_id' => $m->tempat_pkl_id])->toJson() }},
             selectedMurids: [],
             autoSelectMurids() {
                 // Cari murid yang memiliki tempat_pkl_id yang sama dengan selectedTempatPkl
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
        <h3 class="font-bold text-base text-slate-900 dark:text-white mb-6">Form Catat Kunjungan Monitoring</h3>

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

        <form action="{{ route('guru.monitoring.store') }}" method="POST" enctype="multipart/form-data" @submit="submitted = true">
            @csrf

            <!-- Form Grid -->
            <div class="space-y-6">
                
                <!-- Pilih Tempat PKL (DU/DI) -->
                <div class="space-y-1.5">
                    <label for="tempat_pkl_id" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tempat PKL (DU/DI)</label>
                    <select name="tempat_pkl_id" id="tempat_pkl_id" x-model="selectedTempatPkl" @change="autoSelectMurids()" required class="w-full py-2.5 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">-- Pilih Tempat Perusahaan PKL --</option>
                        @foreach($tempatPkls as $company)
                            <option value="{{ $company->id }}" {{ old('tempat_pkl_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->nama_perusahaan }} (Pembimbing DU/DI: {{ $company->nama_pembimbing }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Kunjungan -->
                <div class="space-y-1.5">
                    <label for="tanggal_kunjungan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', now()->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Murid yang Dikunjungi (Checkbox List dengan Sorotan Otomatis) -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Murid yang Dikunjungi</label>
                    <p class="text-xs text-slate-400">Pilih satu atau lebih siswa bimbingan Anda yang dikunjungi pada tanggal tersebut.</p>
                    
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
                    <textarea name="catatan_monitoring" id="catatan_monitoring" rows="6" placeholder="Tuliskan perkembangan murid, kondisi kesehatan, kedisiplinan, catatan dari instruktur DU/DI, dll..." required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('catatan_monitoring') }}</textarea>
                </div>

                <!-- Unggah Foto Dokumentasi (Maks 5) -->
                <div class="space-y-2" x-data="{ filesCount: 0 }">
                    <label for="photos" class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Foto Dokumentasi Kunjungan (Maksimal 5)</label>
                    <input type="file" name="photos[]" id="photos" multiple accept="image/*" @change="filesCount = $event.target.files.length" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 dark:file:bg-purple-950/40 file:text-purple-600 dark:file:text-purple-400 hover:file:bg-purple-100 dark:hover:file:bg-purple-900/40 cursor-pointer">
                    <p class="text-xs text-slate-400">Format: JPG, JPEG, PNG, WEBP. Maks: 5 MB per foto. Foto akan dikompresi, diubah ke WebP, dan diberi tanda air.</p>
                    <div x-show="filesCount > 0" class="text-xs text-slate-500 font-semibold mt-1">
                        <span x-text="filesCount"></span> file dipilih.
                        <span x-show="filesCount > 5" class="text-rose-500 font-bold block mt-1">Peringatan: Maksimal 5 foto diizinkan! Kelebihannya akan diabaikan.</span>
                    </div>
                </div>

            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3">
                <a href="{{ route('guru.monitoring.index') }}" class="py-2.5 px-5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm transition-all">
                    Batal
                </a>
                <button type="submit" :disabled="submitted" class="py-2.5 px-6 rounded-xl bg-purple-600 hover:bg-purple-500 disabled:opacity-50 text-white font-semibold text-sm transition-all shadow-lg shadow-purple-500/10 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Simpan Laporan Kunjungan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
