<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'JURNALKU') }}</title>

        <!-- Favicon SVG (Book Icon) -->
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📘</text></svg>">

        <!-- Google Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Forced Dark Mode head script -->
        <script>
            document.documentElement.classList.add('dark');
        </script>
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased text-slate-800 dark:text-slate-200">
        <div x-data="{
            sidebarOpen: false,
            sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
            profileDropdown: false,
            notificationsDropdown: false,
            toggleSidebar() {
                this.sidebarCollapsed = !this.sidebarCollapsed;
                localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
            }
        }" class="min-h-screen flex bg-slate-50 dark:bg-slate-950 transition-colors duration-200">

            <!-- SIDEBAR: BACKDROP MOBILE -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm md:hidden transition-opacity" style="display: none;"></div>

            <!-- SIDEBAR: UTAMA -->
            <aside :class="{ 
                'translate-x-0': sidebarOpen, 
                '-translate-x-full': !sidebarOpen,
                'md:w-64': !sidebarCollapsed,
                'md:w-20': sidebarCollapsed
            }" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-100 flex flex-col transition-all duration-300 ease-in-out md:static md:translate-x-0 border-r border-slate-800 shadow-xl">
                
                <!-- Logo & Brand Header -->
                <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                        @if(setting('brand_logo'))
                            <img src="{{ asset('storage/' . setting('brand_logo')) }}" class="flex-shrink-0 w-8 h-8 rounded-xl object-cover shadow-lg shadow-blue-500/20">
                        @else
                            <div class="flex-shrink-0 w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center font-bold text-white shadow-lg shadow-blue-500/20">J</div>
                        @endif
                        <span x-show="!sidebarCollapsed" class="font-bold text-lg tracking-wider bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent transition-opacity duration-300">{{ setting('brand_nama_sekolah', 'JURNALKU') }}</span>
                    </a>
                    <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigasi Sidebar Links -->
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    
                    <!-- MENU BERDASARKAN ROLE -->
                    @if(auth()->user()->isAdmin())
                        <!-- Admin Links -->
                        <x-sidebar-link route="admin.dashboard" icon="home" label="Dashboard" />
                        <x-sidebar-link route="admin.guru.index" icon="users" label="Master Guru" />
                        <x-sidebar-link route="admin.murid.index" icon="user-group" label="Master Murid" />
                        <x-sidebar-link route="admin.tempat-pkl.index" icon="briefcase" label="Tempat PKL" />
                        <x-sidebar-link route="admin.plotting.index" icon="map-pin" label="Plotting PKL" />
                        <x-sidebar-link route="admin.announcement.index" icon="megaphone" label="Pengumuman PKL" />
                        <x-sidebar-link route="admin.logs.index" icon="shield-alert" label="Log Aktivitas" />
                        <x-sidebar-link route="admin.settings.index" icon="cog" label="Pengaturan" />
                    @elseif(auth()->user()->isGuru())
                        <!-- Guru Links -->
                        <x-sidebar-link route="guru.dashboard" icon="home" label="Dashboard" />
                        <x-sidebar-link route="guru.review.index" icon="check-circle" label="Review Jurnal" />
                        <x-sidebar-link route="guru.monitoring.index" icon="map-pin" label="Kunjungan Industri" />
                    @elseif(auth()->user()->isMurid())
                        <!-- Murid Links -->
                        <x-sidebar-link route="murid.dashboard" icon="home" label="Dashboard" />
                        <x-sidebar-link route="murid.journal.index" icon="book-open" label="Jurnal Harian" />
                    @endif

                </nav>

                <!-- Logout Button in Sidebar -->
                <div class="p-4 border-t border-slate-800">
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl text-rose-400 hover:bg-rose-950/20 hover:text-rose-300 transition-all" :title="sidebarCollapsed ? 'Keluar' : ''">
                            <div class="flex-shrink-0 w-5 h-5">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                            </div>
                            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Keluar</span>
                        </button>
                    </form>
                </div>

                <!-- Sidebar Footer Toggle (Desktop Collapse Trigger) -->
                <div class="hidden md:flex p-4 border-t border-slate-800 justify-center">
                    <button @click="toggleSidebar()" class="w-full py-2 bg-slate-950/40 hover:bg-slate-950/80 text-slate-400 hover:text-white rounded-xl flex items-center justify-center transition-colors">
                        <template x-if="!sidebarCollapsed">
                            <span class="flex items-center gap-2 text-xs font-medium"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg> Sembunyikan</span>
                        </template>
                        <template x-if="sidebarCollapsed">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                        </template>
                    </button>
                </div>
            </aside>

            <!-- KONTEN UTAMA WRAPPER -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                
                <!-- TOP NAVBAR -->
                <header class="h-16 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800/80 px-6 flex items-center justify-between flex-shrink-0 z-30 shadow-sm transition-colors">
                    
                    <!-- Hamburg Menu (Mobile) & Title -->
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        @isset($header)
                            <div class="font-bold text-lg text-slate-950 dark:text-white truncate">
                                {{ $header }}
                            </div>
                        @else
                            <div class="font-bold text-lg text-slate-950 dark:text-white">
                                JURNALKU
                            </div>
                        @endisset
                    </div>

                    <!-- Right Top Actions -->
                    <div class="flex items-center gap-4">
                        
                        <!-- Dark Mode Toggle Removed -->

                        <!-- Notification Dropdown -->
                        @php
                            $unreadNotifications = auth()->user()->unreadNotifications;
                        @endphp
                        <div class="relative" @click.away="notificationsDropdown = false">
                            <button @click="notificationsDropdown = !notificationsDropdown" class="relative p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                @if($unreadNotifications->count() > 0)
                                    <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white dark:ring-slate-900 animate-pulse"></span>
                                @endif
                            </button>

                            <!-- Notification Panel Popover -->
                            <div x-show="notificationsDropdown" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                                 class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl z-50 overflow-hidden" style="display: none;">
                                
                                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-950/20">
                                    <span class="font-semibold text-sm">Notifikasi</span>
                                    @if($unreadNotifications->count() > 0)
                                        <form action="{{ route('notifications.read-all') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-xs text-blue-600 hover:text-blue-500 dark:text-blue-400 font-medium">Tandai semua dibaca</button>
                                        </form>
                                    @endif
                                </div>

                                <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                                    @forelse($unreadNotifications as $notification)
                                        <div class="p-4 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">{{ $notification->created_at->diffForHumans() }}</p>
                                            <p class="text-sm text-slate-800 dark:text-slate-200 font-medium leading-relaxed">{{ $notification->data['message'] }}</p>
                                        </div>
                                    @empty
                                        <div class="p-6 text-center text-slate-400 dark:text-slate-500">
                                            <svg class="w-8 h-8 mx-auto mb-2 text-slate-300 dark:text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                            <p class="text-xs">Tidak ada notifikasi baru</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Profile User Dropdown -->
                        <div class="relative" @click.away="profileDropdown = false">
                            <button @click="profileDropdown = !profileDropdown" class="flex items-center gap-3 hover:opacity-90 transition-opacity">
                                <div class="w-9 h-9 rounded-xl bg-slate-200 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 overflow-hidden flex items-center justify-center font-bold text-slate-600 dark:text-slate-300">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                </div>
                            </button>

                            <!-- Profile Panel Popover -->
                            <div x-show="profileDropdown" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                                 class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl z-50 overflow-hidden" style="display: none;">
                                
                                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800">
                                    <p class="text-sm font-semibold text-slate-950 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 capitalize mt-0.5">{{ auth()->user()->role }}</p>
                                </div>

                                <div class="p-1.5 divide-y divide-slate-100 dark:divide-slate-800/80">
                                    <div>
                                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Profil Saya
                                        </a>
                                    </div>
                                    <div class="pt-1.5">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/20 rounded-lg transition-colors text-left">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg> Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </header>

                <!-- PAGE CONTENT WRAPPER -->
                <main class="flex-1 overflow-y-auto p-6 md:p-8 flex flex-col justify-between">
                    <div class="flex-1">
                        {{ $slot }}
                    </div>
                    <footer class="mt-8 text-right text-xs text-slate-500 dark:text-slate-500">
                        {{ setting('brand_teks_footer', '© 2026 JURNALKU') }}
                    </footer>
                </main>

            </div>

            <!-- Toast Toast Notification -->
            @if(session('success') || session('error'))
            <div x-data="{ show: true }" 
                 x-init="setTimeout(() => show = false, 5000)" 
                 x-show="show" 
                 x-transition:enter="transform ease-out duration-300 transition"
                 x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                 x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden pointer-events-auto" style="display: none;">
                <div class="p-4 flex items-start">
                    <div class="flex-shrink-0">
                        @if(session('success'))
                        <svg class="h-6 w-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        @else
                        <svg class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        @endif
                    </div>
                    <div class="ml-3 flex-1 pt-0.5">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">
                            {{ session('success') ? 'Berhasil' : 'Pemberitahuan' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ session('success') ?? session('error') }}
                        </p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="show = false" class="bg-transparent rounded-md inline-flex text-slate-400 hover:text-slate-500 focus:outline-none">
                            <span class="sr-only">Tutup</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </body>
</html>
