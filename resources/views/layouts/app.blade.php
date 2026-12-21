<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIPEFA') }} — Universitas Bengkulu</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f4f6fa] text-slate-900">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
            {{-- Backdrop Mobile Sidebar --}}
            <div
                x-cloak
                x-show="sidebarOpen"
                @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-xs lg:hidden"
            ></div>

            {{-- Sidebar Navigasi --}}
            @include('layouts.navigation')

            {{-- Konten Utama Kanan --}}
            <div class="flex-1 flex flex-col min-w-0">
                {{-- Top Header Bar --}}
                <header class="print:hidden sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200/80">
                    <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <button
                                type="button"
                                @click="sidebarOpen = true"
                                class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-[#0b234d] hover:bg-slate-100 focus:outline-none"
                                aria-label="Buka menu"
                            >
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            {{-- Search Cepat Laporan --}}
                            <form method="GET" action="{{ route('reports.index') }}" class="hidden sm:flex items-center w-full max-w-sm">
                                <div class="relative w-full">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Cari laporan fasilitas..."
                                        class="w-full pl-10 pr-4 py-2 text-sm bg-slate-100/80 border border-slate-200/80 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:border-[#0b234d] focus:ring-[#0b234d] transition"
                                    />
                                </div>
                            </form>
                        </div>

                        <div class="flex items-center gap-3">
                            @if (Auth::user()->isPetugas() && Route::has('notifications.index'))
                                @php
                                    $initialUnread = Auth::user()->unreadNotifications()->count();
                                @endphp
                                <div
                                    class="relative"
                                    x-data="{
                                        open: false,
                                        unreadCount: {{ $initialUnread }},
                                        items: [],
                                        loaded: false,
                                        async fetchNotifications() {
                                            try {
                                                const res = await fetch('{{ route('notifications.unread-count') }}', {
                                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                                                });
                                                if (res.ok) {
                                                    const data = await res.json();
                                                    this.unreadCount = data.unread_count ?? 0;
                                                    this.items = Array.isArray(data.items) ? data.items : [];
                                                    this.loaded = true;
                                                }
                                            } catch (e) {}
                                        },
                                        init() {
                                            setInterval(() => this.fetchNotifications(), 20000);
                                        }
                                    }"
                                    x-init="init()"
                                >
                                    <button
                                        type="button"
                                        @click="open = !open; if (open) fetchNotifications();"
                                        class="relative p-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-[#0b234d] hover:border-[#0b234d] transition focus:outline-none"
                                        aria-label="Notifikasi petugas"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        <span
                                            x-cloak
                                            x-show="unreadCount > 0"
                                            x-text="unreadCount > 99 ? '99+' : unreadCount"
                                            class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white"
                                        ></span>
                                    </button>

                                    <div
                                        x-cloak
                                        x-show="open"
                                        @click.outside="open = false"
                                        class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white shadow-xl border border-slate-200 overflow-hidden z-50"
                                    >
                                        <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                            <span class="text-sm font-bold text-[#0b234d]">Notifikasi Petugas</span>
                                            <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-[#0b234d] hover:underline">
                                                Lihat Semua
                                            </a>
                                        </div>
                                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                                            <template x-if="!loaded">
                                                <div class="p-4 text-xs text-slate-400 text-center">Memuat notifikasi...</div>
                                            </template>
                                            <template x-if="loaded && items.length === 0">
                                                <div class="p-6 text-xs text-slate-500 text-center">Belum ada notifikasi masuk.</div>
                                            </template>
                                            <template x-for="item in items" :key="item.id">
                                                <a
                                                    :href="item.action_url || '{{ route('notifications.index') }}'"
                                                    class="block px-4 py-3 hover:bg-slate-50 transition"
                                                    :class="item.read ? 'opacity-75' : 'bg-blue-50/40'"
                                                >
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span
                                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                                                            :class="{
                                                                'bg-sky-100 text-sky-800': item.kind === 'laporan_baru',
                                                                'bg-emerald-100 text-emerald-800': item.kind === 'chat',
                                                                'bg-amber-100 text-amber-900': item.kind === 'telepon'
                                                            }"
                                                            x-text="item.kind === 'laporan_baru' ? 'Laporan Baru' : (item.kind === 'telepon' ? 'Telepon' : 'Chat')"
                                                        ></span>
                                                        <span class="text-[11px] text-slate-400" x-text="item.created_at"></span>
                                                    </div>
                                                    <div class="mt-1 text-xs font-bold text-slate-900 line-clamp-1" x-text="item.title"></div>
                                                    <div class="mt-0.5 text-xs text-slate-600 line-clamp-2" x-text="item.message"></div>
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            @elseif (Route::has('contact-petugas.create'))
                                <a href="{{ route('contact-petugas.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-400 text-slate-950 text-xs font-bold hover:bg-amber-300 transition">
                                    Hubungi Petugas
                                </a>
                            @endif

                            <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ Auth::user()->isPetugas() ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-blue-50 text-[#0b234d] border border-blue-200' }}">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>

                            <x-dropdown align="right" width="52">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-2.5 pl-1.5 pr-2.5 py-1 rounded-xl hover:bg-slate-100 transition focus:outline-none">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#0b234d] to-[#1a4898] text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 2)) }}
                                        </div>
                                        <div class="hidden md:block text-left leading-tight">
                                            <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                                            <div class="text-[11px] text-slate-500">{{ Auth::user()->email }}</div>
                                        </div>
                                        <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="px-4 py-2 border-b border-slate-100 md:hidden">
                                        <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                                        <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                                    </div>

                                    <x-dropdown-link :href="route('profile.edit')">
                                        Profil Akun
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                            Keluar
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                {{-- Page Heading (untuk halaman non-dashboard yang menyediakan slot header) --}}
                @isset($header)
                    <div class="bg-white border-b border-slate-200/70">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                {{-- Page Content --}}
                <main class="flex-1">
                    <x-flash-messages />
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
