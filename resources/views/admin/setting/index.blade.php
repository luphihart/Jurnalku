<x-app-layout>
    <x-slot name="header">
        Pengaturan Identitas & Branding Aplikasi
    </x-slot>

    <div class="space-y-6">
        <!-- Banner Intro -->
        <div class="p-6 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-900 to-blue-950 border border-slate-800 shadow-lg relative overflow-hidden">
            <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-blue-500/10 blur-[80px] pointer-events-none"></div>
            <div class="relative z-10">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Branding & Identitas Sekolah</span>
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed max-w-3xl mt-1">
                    Sesuaikan nama sekolah, teks copyright footer, logo, alamat lengkap, dan informasi kepala sekolah. Pengaturan ini akan diterapkan secara dinamis di seluruh layout aplikasi dan kop laporan PDF/Excel.
                </p>
            </div>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            <!-- LEFT: LOGO & VISUAL BRANDING CARD (1/3 width) -->
            <div class="lg:col-span-1 p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm space-y-6 flex flex-col justify-between transition-colors">
                <div class="space-y-4">
                    <h3 class="font-bold text-base text-white pb-3 border-b border-slate-800">Logo & Visual</h3>
                    
                    <!-- Logo Preview & Upload -->
                    <div class="flex flex-col items-center justify-center p-4 rounded-2xl bg-slate-950/40 border border-dashed border-slate-800 text-center relative group">
                        <div class="relative w-32 h-32 rounded-3xl bg-slate-950 border border-slate-800 overflow-hidden flex items-center justify-center font-bold text-slate-500 shadow-inner">
                            @if(setting('brand_logo'))
                                <img id="logo-preview-image" src="{{ asset('storage/' . setting('brand_logo')) }}" class="w-full h-full object-cover">
                            @else
                                <div id="logo-preview-placeholder" class="text-slate-600 flex flex-col items-center">
                                    <svg class="w-10 h-10 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 0 11-.75 0 .375 0 01.75 0z"/>
                                    </svg>
                                    <span class="text-[10px] uppercase font-bold tracking-wider">No Logo</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="mt-4 w-full">
                            <label for="brand_logo" class="cursor-pointer inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl border border-slate-800 bg-slate-900 hover:bg-slate-800 text-slate-200 font-semibold text-xs transition-colors">
                                Pilih File Logo
                            </label>
                            <input id="brand_logo" type="file" name="brand_logo" accept="image/*" class="hidden" onchange="previewLogo(this)">
                            <p class="text-[10px] text-slate-400 mt-2">Format: JPG, PNG, WEBP (Max: 2MB). Gunakan latar transparan atau rasio persegi untuk hasil terbaik.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800/80">
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Logo ini akan ditampilkan di bagian kiri atas halaman utama, sidebar menu, serta halaman login sebagai identitas visual sekolah Anda.
                    </p>
                </div>
            </div>

            <!-- RIGHT: BRANDING INFORMATION DETAILS CARD (2/3 width) -->
            <div class="lg:col-span-2 p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm space-y-6 transition-colors">
                <h3 class="font-bold text-base text-white pb-3 border-b border-slate-800">Detail Informasi & Branding</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- School Name -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="brand_nama_sekolah" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Nama Sekolah / SMK <span class="text-rose-500">*</span>
                        </label>
                        <input id="brand_nama_sekolah" type="text" name="brand_nama_sekolah" value="{{ old('brand_nama_sekolah', setting('brand_nama_sekolah', 'SMK Negeri 2 Pati')) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-850 bg-slate-950/45 text-white placeholder-slate-500 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        <x-input-error :messages="$errors->get('brand_nama_sekolah')" class="mt-1" />
                    </div>

                    <!-- Footer Text -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="brand_teks_footer" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Teks Footer / Hak Cipta <span class="text-rose-500">*</span>
                        </label>
                        <input id="brand_teks_footer" type="text" name="brand_teks_footer" value="{{ old('brand_teks_footer', setting('brand_teks_footer', '© 2026 JURNALKU - SMKN 2 PATI')) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-850 bg-slate-950/45 text-white placeholder-slate-500 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        <x-input-error :messages="$errors->get('brand_teks_footer')" class="mt-1" />
                    </div>

                    <!-- Principal Name -->
                    <div class="space-y-1.5">
                        <label for="brand_kepala_sekolah" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Nama Kepala Sekolah
                        </label>
                        <input id="brand_kepala_sekolah" type="text" name="brand_kepala_sekolah" value="{{ old('brand_kepala_sekolah', setting('brand_kepala_sekolah')) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-850 bg-slate-950/45 text-white placeholder-slate-500 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        <x-input-error :messages="$errors->get('brand_kepala_sekolah')" class="mt-1" />
                    </div>

                    <!-- Principal NIP -->
                    <div class="space-y-1.5">
                        <label for="brand_nip_kepala_sekolah" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            NIP Kepala Sekolah
                        </label>
                        <input id="brand_nip_kepala_sekolah" type="text" name="brand_nip_kepala_sekolah" value="{{ old('brand_nip_kepala_sekolah', setting('brand_nip_kepala_sekolah')) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-850 bg-slate-950/45 text-white placeholder-slate-500 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        <x-input-error :messages="$errors->get('brand_nip_kepala_sekolah')" class="mt-1" />
                    </div>

                    <!-- School Website -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="brand_website" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Website Sekolah
                        </label>
                        <input id="brand_website" type="url" name="brand_website" value="{{ old('brand_website', setting('brand_website')) }}" placeholder="https://smkn2pati.sch.id"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-850 bg-slate-950/45 text-white placeholder-slate-500 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                        <x-input-error :messages="$errors->get('brand_website')" class="mt-1" />
                    </div>

                    <!-- School Full Address -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="brand_alamat_sekolah" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Alamat Lengkap Sekolah <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="brand_alamat_sekolah" name="brand_alamat_sekolah" rows="3" required
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-850 bg-slate-950/45 text-white placeholder-slate-500 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">{{ old('brand_alamat_sekolah', setting('brand_alamat_sekolah', 'Jl. Joyokusumo No.19, Pati')) }}</textarea>
                        <x-input-error :messages="$errors->get('brand_alamat_sekolah')" class="mt-1" />
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-4 border-t border-slate-800 flex justify-end">
                    <button type="submit" class="py-2.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center gap-2">>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Script for Live Logo Preview -->
    <script>
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var imagePreview = document.getElementById('logo-preview-image');
                    if (imagePreview) {
                        imagePreview.src = e.target.result;
                    } else {
                        // Create image element if it was a placeholder
                        var placeholder = document.getElementById('logo-preview-placeholder');
                        if (placeholder) {
                            var parent = placeholder.parentNode;
                            parent.removeChild(placeholder);
                            var img = document.createElement('img');
                            img.id = 'logo-preview-image';
                            img.src = e.target.result;
                            img.className = 'w-full h-full object-cover';
                            parent.appendChild(img);
                        }
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
