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
                <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200/80">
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
