<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KP-Infor') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
    <!-- Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

    <!-- Scripts & Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(197, 197, 211, 0.3);
            box-shadow: 0 10px 30px rgba(0, 35, 111, 0.04);
        }
        .sidebar-gradient {
            background: linear-gradient(180deg, #00236f 0%, #1e3a8a 100%);
        }
        body {
            background-color: #f8f9fb;
            color: #191c1e;
            min-height: max(884px, 100dvh);
        }
        .sidebar-active {
            transition: transform 0.2s;
        }
        .sidebar-active:active {
            transform: scale(0.98);
        }
    </style>
    @livewireStyles
</head>
<body class="font-body text-sm antialiased overflow-x-hidden" x-data="{ mobileSidebarOpen: false }">
    <!-- Navigation Drawer (Sidebar) for Desktop -->
    <aside class="hidden lg:flex flex-col h-screen w-[260px] fixed left-0 top-0 sidebar-gradient p-4 z-50 shadow-lg overflow-y-auto">
        <div class="flex items-center gap-3 px-2 mb-8 mt-2">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary font-bold text-xl">KP</div>
            <span class="text-xl font-headline font-bold text-on-primary">KP-Infor</span>
        </div>

        <nav class="flex-1 flex flex-col gap-2">
            <!-- Universal Dashboard Link -->
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('dashboard') || request()->routeIs('*.dashboard') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-semibold text-xs tracking-wide">Dashboard</span>
            </a>

            @if(auth()->user()->isAdmin())
                <div class="px-4 pt-4 pb-2 text-[10px] uppercase font-bold tracking-widest text-on-primary/40">Master Data</div>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.mahasiswa') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('admin.mahasiswa') }}">
                    <span class="material-symbols-outlined">school</span>
                    <span class="font-semibold text-xs tracking-wide">Data Mahasiswa</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.dosen') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('admin.dosen') }}">
                    <span class="material-symbols-outlined">person_pin_circle</span>
                    <span class="font-semibold text-xs tracking-wide">Data Dosen</span>
                </a>
                <div class="px-4 pt-4 pb-2 text-[10px] uppercase font-bold tracking-widest text-on-primary/40">Transaksi KP</div>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.pengajuan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('admin.pengajuan') }}">
                    <span class="material-symbols-outlined">description</span>
                    <span class="font-semibold text-xs tracking-wide">Pengajuan KP</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.users') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('admin.users') }}">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    <span class="font-semibold text-xs tracking-wide">Manajemen User</span>
                </a>
            @endif

            @if(auth()->user()->isMahasiswa())
                <div class="px-4 pt-4 pb-2 text-[10px] uppercase font-bold tracking-widest text-on-primary/40">Mahasiswa Fitur</div>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('mahasiswa.pengajuan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('mahasiswa.pengajuan') }}">
                    <span class="material-symbols-outlined">note_add</span>
                    <span class="font-semibold text-xs tracking-wide">Pengajuan KP</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('mahasiswa.dokumen') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('mahasiswa.dokumen') }}">
                    <span class="material-symbols-outlined">article</span>
                    <span class="font-semibold text-xs tracking-wide">Dokumen & Laporan</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('mahasiswa.progress') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('mahasiswa.progress') }}">
                    <span class="material-symbols-outlined">timeline</span>
                    <span class="font-semibold text-xs tracking-wide">Monitoring Progres</span>
                </a>
            @endif

            @if(auth()->user()->isDosen())
                <div class="px-4 pt-4 pb-2 text-[10px] uppercase font-bold tracking-widest text-on-primary/40">Dosen Fitur</div>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('dosen.pengajuan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('dosen.pengajuan') }}">
                    <span class="material-symbols-outlined">rate_review</span>
                    <span class="font-semibold text-xs tracking-wide">Konfirmasi Pengajuan</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('dosen.bimbingan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('dosen.bimbingan') }}">
                    <span class="material-symbols-outlined">groups</span>
                    <span class="font-semibold text-xs tracking-wide">Mahasiswa Bimbingan</span>
                </a>
            @endif
        </nav>

        <div class="mt-auto pt-4 border-t border-on-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-[#90a8ff] font-bold text-sm shrink-0 uppercase border border-white/20">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-on-primary font-bold text-xs truncate">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->isAdmin())
                        <span class="text-on-primary opacity-60 text-[10px]">Koordinator KP</span>
                    @elseif(auth()->user()->isDosen())
                        <span class="text-on-primary opacity-60 text-[10px]">Dosen Pembimbing</span>
                    @elseif(auth()->user()->isMahasiswa())
                        <span class="text-on-primary opacity-60 text-[10px] truncate">{{ auth()->user()->mahasiswa->nim ?? 'NIM Mahasiswa' }}</span>
                    @endif
                </div>
            </div>
            <p class="text-on-primary/30 text-[9px] mt-4 uppercase tracking-widest text-center">V.1.0.4 Academic Excellence</p>
        </div>
    </aside>

    <!-- Mobile Sidebar overlay and drawer -->
    <div x-show="mobileSidebarOpen" class="fixed inset-0 z-50 flex lg:hidden" x-ref="dialog" aria-modal="true" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="mobileSidebarOpen = false" x-show="mobileSidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
        <div class="relative flex w-full max-w-xs flex-1 flex-col sidebar-gradient p-4" x-show="mobileSidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
            <div class="absolute right-4 top-4">
                <button type="button" class="text-white hover:opacity-85" @click="mobileSidebarOpen = false">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="flex items-center gap-3 px-2 mb-8 mt-2">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary font-bold text-xl">KP</div>
                <span class="text-xl font-headline font-bold text-on-primary">KP-Infor</span>
            </div>
            <nav class="flex-1 flex flex-col gap-2">
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('dashboard') || request()->routeIs('*.dashboard') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70 hover:bg-white/10 hover:opacity-100' }}" href="{{ route('dashboard') }}" @click="mobileSidebarOpen = false">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-semibold text-xs tracking-wide">Dashboard</span>
                </a>
                @if(auth()->user()->isAdmin())
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.mahasiswa') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('admin.mahasiswa') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">school</span>
                        <span class="font-semibold text-xs tracking-wide">Data Mahasiswa</span>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.dosen') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('admin.dosen') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">person_pin_circle</span>
                        <span class="font-semibold text-xs tracking-wide">Data Dosen</span>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.pengajuan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('admin.pengajuan') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">description</span>
                        <span class="font-semibold text-xs tracking-wide">Pengajuan KP</span>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('admin.users') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('admin.users') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">manage_accounts</span>
                        <span class="font-semibold text-xs tracking-wide">Manajemen User</span>
                    </a>
                @endif
                @if(auth()->user()->isMahasiswa())
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('mahasiswa.pengajuan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('mahasiswa.pengajuan') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">note_add</span>
                        <span class="font-semibold text-xs tracking-wide">Pengajuan KP</span>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('mahasiswa.dokumen') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('mahasiswa.dokumen') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">article</span>
                        <span class="font-semibold text-xs tracking-wide">Dokumen & Laporan</span>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('mahasiswa.progress') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('mahasiswa.progress') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">timeline</span>
                        <span class="font-semibold text-xs tracking-wide">Monitoring Progres</span>
                    </a>
                @endif
                @if(auth()->user()->isDosen())
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('dosen.pengajuan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('dosen.pengajuan') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">rate_review</span>
                        <span class="font-semibold text-xs tracking-wide">Konfirmasi Pengajuan</span>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg sidebar-active transition-all {{ request()->routeIs('dosen.bimbingan') ? 'bg-primary-container text-on-primary-container font-semibold' : 'text-on-primary opacity-70' }}" href="{{ route('dosen.bimbingan') }}" @click="mobileSidebarOpen = false">
                        <span class="material-symbols-outlined">groups</span>
                        <span class="font-semibold text-xs tracking-wide">Mahasiswa Bimbingan</span>
                    </a>
                @endif
            </nav>
            <div class="mt-auto pt-4 border-t border-on-primary/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-[#90a8ff] font-bold text-sm shrink-0 uppercase border border-white/20">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-on-primary font-bold text-xs truncate">{{ auth()->user()->name }}</span>
                        <span class="text-on-primary opacity-60 text-[10px] capitalize">{{ auth()->user()->role }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top App Bar -->
    <header class="fixed top-0 right-0 w-full lg:w-[calc(100%-260px)] z-40 flex justify-between items-center px-gutter py-4 bg-surface/85 backdrop-blur-md border-b border-outline-variant/30 shadow-sm">
        <div class="flex items-center gap-4">
            <button @click="mobileSidebarOpen = true" class="lg:hidden p-2 hover:bg-surface-container-high transition-colors rounded-lg">
                <span class="material-symbols-outlined text-primary">menu</span>
            </button>
            <h1 class="text-lg font-headline font-bold text-primary">@yield('page_title', 'Dashboard')</h1>
        </div>
        <div class="flex items-center gap-4">
            <!-- Profile Settings -->
            <a href="{{ route('profile.edit') }}" class="p-2 hover:bg-surface-container-high transition-colors rounded-full text-on-surface-variant flex items-center justify-center" title="Pengaturan Profil">
                <span class="material-symbols-outlined">settings</span>
            </a>
            <!-- Logout Button (POST) -->
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="p-2 hover:bg-red-50 text-error transition-colors rounded-full flex items-center justify-center" title="Keluar">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </form>

            <div class="w-8 h-8 rounded-full bg-[#dce1ff] text-primary flex items-center justify-center font-bold text-xs uppercase ring-2 ring-primary/10 overflow-hidden">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
        </div>
    </header>

    <!-- Main Content Canvas -->
    <main class="lg:ml-[260px] pt-24 pb-24 lg:pb-12 px-4 md:px-gutter max-w-container-max mx-auto relative z-10">
        <!-- Toast Flash Messages -->
        @if (session()->has('message'))
            <div class="mb-6 p-4 rounded-xl glass-card border-l-4 border-l-[#27c38a] flex items-center justify-between shadow-sm animate-fade-in">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[#27c38a]">check_circle</span>
                    <span class="text-sm font-semibold text-on-surface">{{ session('message') }}</span>
                </div>
                <button class="text-on-surface-variant hover:text-on-surface" onclick="this.parentElement.remove()">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="mb-6 p-4 rounded-xl glass-card border-l-4 border-l-error flex items-center justify-between shadow-sm animate-fade-in">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-error">error</span>
                    <span class="text-sm font-semibold text-on-surface">{{ session('error') }}</span>
                </div>
                <button class="text-on-surface-variant hover:text-on-surface" onclick="this.parentElement.remove()">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Bottom Navigation Bar (Mobile Only) -->
    <nav class="lg:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center h-16 bg-surface border-t border-outline-variant/30 shadow-[0_-4px_20px_rgba(30,58,138,0.08)] rounded-t-xl">
        <a class="flex flex-col items-center justify-center text-primary font-bold transition-transform scale-95" href="{{ route('dashboard') }}">
            <span class="material-symbols-outlined">home</span>
            <span class="text-[10px] font-semibold">Home</span>
        </a>
        @if(auth()->user()->isAdmin())
            <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('admin.pengajuan') }}">
                <span class="material-symbols-outlined">description</span>
                <span class="text-[10px] font-semibold">Pengajuan</span>
            </a>
            <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('admin.mahasiswa') }}">
                <span class="material-symbols-outlined">school</span>
                <span class="text-[10px] font-semibold">Mahasiswa</span>
            </a>
        @endif
        @if(auth()->user()->isMahasiswa())
            <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('mahasiswa.pengajuan') }}">
                <span class="material-symbols-outlined">note_add</span>
                <span class="text-[10px] font-semibold">Daftar KP</span>
            </a>
            <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('mahasiswa.progress') }}">
                <span class="material-symbols-outlined">timeline</span>
                <span class="text-[10px] font-semibold">Progres</span>
            </a>
        @endif
        @if(auth()->user()->isDosen())
            <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('dosen.pengajuan') }}">
                <span class="material-symbols-outlined">rate_review</span>
                <span class="text-[10px] font-semibold">Review</span>
            </a>
            <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('dosen.bimbingan') }}">
                <span class="material-symbols-outlined">groups</span>
                <span class="text-[10px] font-semibold">Bimbingan</span>
            </a>
        @endif
        <a class="flex flex-col items-center justify-center text-on-surface-variant opacity-70 hover:opacity-100 hover:text-primary transition-all" href="{{ route('profile.edit') }}">
            <span class="material-symbols-outlined">person</span>
            <span class="text-[10px] font-semibold">Profil</span>
        </a>
    </nav>

    <script>
        // Hover animation logic for cards
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.glass-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-2px)';
                    card.style.transition = 'all 0.3s ease';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
    @livewireScripts
</body>
</html>
