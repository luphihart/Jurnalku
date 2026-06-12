<x-app-layout>
    <x-slot name="header">
        Log Aktivitas Sistem
    </x-slot>

    <!-- Main Container -->
    <div class="space-y-6">
        
        <!-- Tabbed Navigation -->
        <div class="flex border-b border-slate-200 dark:border-slate-800/80">
            <a href="{{ route('admin.logs.index', ['tab' => 'audit']) }}" 
               class="py-3.5 px-6 font-bold text-sm border-b-2 transition-all {{ $tab === 'audit' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300' }} flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Aktivitas Sistem (Audit)
            </a>
            <a href="{{ route('admin.logs.index', ['tab' => 'login']) }}" 
               class="py-3.5 px-6 font-bold text-sm border-b-2 transition-all {{ $tab === 'login' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300' }} flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11.571V11a4 4 0 118 0v.571c0 1.926.306 3.798.877 5.555L17.9 18m0 0h-.01"/>
                </svg>
                Riwayat Login Pengguna
            </a>
        </div>

        @if($tab === 'audit')
            <!-- TAB 1: AUDIT LOGS -->
            <div x-data="{ openLogId: null }" class="space-y-6">
                <!-- Controls and Search -->
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between transition-colors">
                    <div>
                        <h3 class="font-bold text-base text-slate-900 dark:text-white">Jejak Audit Aktivitas</h3>
                        <p class="text-xs text-slate-500 mt-1">Daftar rekaman aktivitas kritis yang dilakukan pengguna untuk memelihara keamanan data.</p>
                    </div>
                    <!-- Search Form -->
                    <form action="{{ route('admin.logs.index') }}" method="GET" class="w-full md:w-1/3">
                        <input type="hidden" name="tab" value="audit">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama aktor, IP, aktivitas..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-55 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-slate-800 dark:text-slate-100">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                                    <th class="pb-3 pr-4">Waktu</th>
                                    <th class="pb-3 px-4">Pengguna (Role)</th>
                                    <th class="pb-3 px-4">Aktivitas</th>
                                    <th class="pb-3 px-4">IP Address</th>
                                    <th class="pb-3 pl-4 text-right">Payload</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                @forelse($logs as $log)
                                    <tr class="text-slate-800 dark:text-slate-200 hover:bg-slate-55/30 dark:hover:bg-slate-800/10 transition-colors">
                                        <td class="py-4 pr-4 whitespace-nowrap text-xs text-slate-500">
                                            {{ $log->created_at->format('d/m/Y H:i:s') }}
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <div class="font-semibold text-sm text-slate-900 dark:text-white">
                                                {{ $log->user ? $log->user->name : 'Sistem' }}
                                            </div>
                                            <div class="text-[10px] text-slate-400 dark:text-slate-500 capitalize mt-0.5">
                                                Peran: {{ $log->role }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4 text-sm font-medium">{{ $log->aktivitas }}</td>
                                        <td class="py-4 px-4 text-sm font-mono text-slate-550 dark:text-slate-400">{{ $log->ip_address }}</td>
                                        <td class="py-4 pl-4 text-right whitespace-nowrap">
                                            @if($log->payload)
                                                <button @click="openLogId = (openLogId === {{ $log->id }} ? null : {{ $log->id }})" class="py-1 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-400 text-xs font-semibold transition-colors">
                                                    <span x-text="openLogId === {{ $log->id }} ? 'Sembunyikan' : 'Lihat Detail'"></span>
                                                </button>
                                            @else
                                                <span class="text-xs text-slate-400 dark:text-slate-600 italic">No Data</span>
                                            @endif
                                        </td>
                                    </tr>
                                    
                                    <!-- Collapsible Payload View -->
                                    @if($log->payload)
                                        <tr x-show="openLogId === {{ $log->id }}" x-transition style="display: none;">
                                            <td colspan="5" class="px-6 py-4 bg-slate-50 dark:bg-slate-950/50 rounded-xl">
                                                <div class="space-y-4">
                                                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Detail Data Aktivitas:</p>
                                                    
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                                        @foreach($log->payload as $key => $val)
                                                            <div class="p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm text-left">
                                                                <span class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ str_replace('_', ' ', $key) }}</span>
                                                                <span class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mt-1 truncate" title="{{ is_array($val) ? json_encode($val) : $val }}">
                                                                    @if(is_array($val))
                                                                        <code class="text-xs font-mono bg-slate-100 dark:bg-slate-800 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">{{ json_encode($val) }}</code>
                                                                    @elseif(filter_var($val, FILTER_VALIDATE_EMAIL))
                                                                        <span class="text-blue-600 dark:text-blue-400 underline">{{ $val }}</span>
                                                                    @elseif(is_string($val) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $val))
                                                                        <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-slate-450" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> {{ \Carbon\Carbon::parse($val)->format('d M Y') }}</span>
                                                                    @else
                                                                        {{ $val ?: '-' }}
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    <div x-data="{ showRaw: false }" class="border-t border-slate-200 dark:border-slate-800/60 pt-3 text-left">
                                                        <button type="button" @click="showRaw = !showRaw" class="text-[10px] font-bold uppercase tracking-wider text-slate-400 hover:text-slate-650 dark:hover:text-slate-300 flex items-center gap-1 focus:outline-none">
                                                            <svg class="w-3 h-3 transition-transform" :class="{ 'rotate-90': showRaw }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                                            Tampilkan Data JSON Mentah (Developer View)
                                                        </button>
                                                        <div x-show="showRaw" x-transition class="mt-2" style="display: none;">
                                                            <pre class="p-4 rounded-xl bg-slate-950 text-emerald-400 text-xs font-mono overflow-x-auto leading-relaxed border border-slate-900">{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                                        </div>
                                                    </div>

                                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold text-left">User Agent: <span class="font-normal">{{ $log->user_agent }}</span></p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-400 dark:text-slate-500">
                                            <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75 75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
                                            <p class="text-sm font-medium">Belum ada data Log Audit</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($logs->hasPages())
                        <div class="mt-6">
                            {{ $logs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- TAB 2: LOGIN HISTORY -->
            <div class="space-y-6">
                <!-- Controls and Search -->
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between transition-colors">
                    <div>
                        <h3 class="font-bold text-base text-slate-900 dark:text-white">Riwayat Autentikasi Masuk</h3>
                        <p class="text-xs text-slate-500 mt-1">Daftar pencatatan aktivitas masuk pengguna ke sistem beserta deteksi perangkat dan IP.</p>
                    </div>
                    <!-- Search Form -->
                    <form action="{{ route('admin.logs.index') }}" method="GET" class="w-full md:w-1/3">
                        <input type="hidden" name="tab" value="login">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, IP, OS, browser..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-55 dark:bg-slate-950 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-slate-800 dark:text-slate-100">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm transition-colors">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                                    <th class="pb-3 pr-4">Waktu Login</th>
                                    <th class="pb-3 px-4">Nama Pengguna (Email)</th>
                                    <th class="pb-3 px-4">Peran (Role)</th>
                                    <th class="pb-3 px-4">IP Address</th>
                                    <th class="pb-3 px-4">OS & Browser</th>
                                    <th class="pb-3 pl-4 text-right">Perangkat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                @forelse($histories as $history)
                                    <tr class="text-slate-800 dark:text-slate-200 hover:bg-slate-55/30 dark:hover:bg-slate-800/10 transition-colors">
                                        <td class="py-4 pr-4 whitespace-nowrap text-xs text-slate-500">
                                            {{ $history->login_at->format('d/m/Y H:i:s') }}
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <div class="font-bold text-sm text-slate-900 dark:text-white">
                                                {{ $history->user ? $history->user->name : 'N/A' }}
                                            </div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                {{ $history->user ? $history->user->email : '-' }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap text-xs capitalize">
                                            @if($history->user)
                                                @if($history->user->isAdmin())
                                                    <span class="font-semibold px-2 py-0.5 rounded bg-rose-50 text-rose-600 dark:bg-rose-950/20 dark:text-rose-400">Admin</span>
                                                @elseif($history->user->isGuru())
                                                    <span class="font-semibold px-2 py-0.5 rounded bg-purple-50 text-purple-600 dark:bg-purple-950/20 dark:text-purple-400">Guru</span>
                                                @else
                                                    <span class="font-semibold px-2 py-0.5 rounded bg-blue-50 text-blue-600 dark:bg-blue-950/20 dark:text-blue-400">Murid</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-sm font-mono text-slate-550 dark:text-slate-400">{{ $history->ip_address }}</td>
                                        <td class="py-4 px-4 text-xs">
                                            <div class="font-semibold text-slate-700 dark:text-slate-300">OS: {{ $history->os }}</div>
                                            <div class="text-slate-400 dark:text-slate-500 mt-0.5">Browser: {{ $history->browser }}</div>
                                        </td>
                                        <td class="py-4 pl-4 text-right text-xs text-slate-500 whitespace-nowrap" title="{{ $history->user_agent }}">
                                            {{ $history->device ?: 'Desktop' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400 dark:text-slate-500">
                                            <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <p class="text-sm font-medium">Belum ada data riwayat login</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($histories->hasPages())
                        <div class="mt-6">
                            {{ $histories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
