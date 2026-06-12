<x-app-layout>
    <x-slot name="header">
        Edit Jurnal Murid
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('guru.review.show', $jurnal->id) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke Detail Jurnal
        </a>
    </div>

    <div class="max-w-3xl p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm" x-data="{ submitted: false }">
        <h3 class="font-bold text-base text-slate-900 dark:text-white mb-6">Form Edit Jurnal Murid</h3>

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

        <form action="{{ route('guru.review.update', $jurnal->id) }}" method="POST" @submit="submitted = true">
            @csrf
            @method('PATCH')

            <!-- Form Grid -->
            <div class="space-y-6">
                <!-- Tanggal Kegiatan -->
                <div class="space-y-1.5">
                    <label for="tanggal_kegiatan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $jurnal->tanggal_kegiatan->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Jam Mulai & Selesai -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="jam_mulai" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', substr($jurnal->jam_mulai, 0, 5)) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="space-y-1.5">
                        <label for="jam_selesai" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', substr($jurnal->jam_selesai, 0, 5)) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Deskripsi Kegiatan -->
                <div class="space-y-1.5">
                    <label for="deskripsi_kegiatan" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi_kegiatan" id="deskripsi_kegiatan" rows="6" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('deskripsi_kegiatan', $jurnal->deskripsi_kegiatan) }}</textarea>
                </div>

                <!-- Kendala & Solusi -->
                <div class="space-y-1.5">
                    <label for="kendala" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Kendala & Solusi (Opsional)</label>
                    <textarea name="kendala" id="kendala" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">{{ old('kendala', $jurnal->kendala) }}</textarea>
                </div>

                <!-- Status Jurnal -->
                <div class="space-y-1.5">
                    <label for="status_jurnal" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Status Verifikasi Jurnal</label>
                    <select name="status_jurnal" id="status_jurnal" required class="w-full py-2.5 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="menunggu" {{ old('status_jurnal', $jurnal->status_jurnal) === 'menunggu' ? 'selected' : '' }}>Menunggu Review</option>
                        <option value="disetujui" {{ old('status_jurnal', $jurnal->status_jurnal) === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    </select>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3">
                <a href="{{ route('guru.review.show', $jurnal->id) }}" class="py-2.5 px-5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-sm transition-all">
                    Batal
                </a>
                <button type="submit" :disabled="submitted" class="py-2.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white font-semibold text-sm transition-all shadow-lg shadow-blue-500/10 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
