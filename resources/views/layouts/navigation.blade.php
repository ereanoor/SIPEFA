<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="print:hidden fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/90 flex flex-col justify-between transition-transform duration-200 ease-out lg:static lg:inset-auto"
>
    <div>
        {{-- Brand Logo UNIB --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-application-logo class="h-9 w-9" />
                <div class="leading-tight">
                    <div class="font-extrabold text-base tracking-tight text-[#0b234d]">SIPEFA</div>
                    <div class="text-[11px] font-medium text-slate-500">Universitas Bengkulu</div>
                </div>
            </a>
            <button
                type="button"
                @click="sidebarOpen = false"
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700"
                aria-label="Tutup menu"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Menu Utama --}}
        <div class="px-4 py-5 space-y-6">
            <div>
                <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Menu
                </div>
                <nav class="space-y-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Dashboard
                        </span>
                    </x-nav-link>

                    @if (Route::has('reports.index'))
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.index', 'reports.show', 'reports.edit')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                {{ Auth::user()->isPetugas() ? 'Semua Laporan' : 'Laporan Saya' }}
                            </span>
                        </x-nav-link>
                    @endif

                    @can('create', \App\Models\Report::class)
                        <x-nav-link :href="route('reports.create')" :active="request()->routeIs('reports.create')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Buat Laporan
                            </span>
                        </x-nav-link>
                    @endcan

                    @if (Auth::user()->isPetugas() && Route::has('locations.index'))
                        <x-nav-link :href="route('locations.index')" :active="request()->routeIs('locations.*')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Data Lokasi
                            </span>
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isPetugas() && Route::has('users.index'))
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                Manajemen Akun
                            </span>
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isPetugas() && Route::has('recapitulation.index'))
                        <x-nav-link :href="route('recapitulation.index')" :active="request()->routeIs('recapitulation.*')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Rekapitulasi
                            </span>
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isPetugas() && Route::has('notifications.index'))
                        @php
                            $sidebarUnreadCount = Auth::user()->unreadNotifications()->count();
                        @endphp
                        <x-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                Notifikasi
                            </span>
                            @if ($sidebarUnreadCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ request()->routeIs('notifications.*') ? 'bg-amber-400 text-slate-950' : 'bg-rose-500 text-white' }}">
                                    {{ $sidebarUnreadCount }}
                                </span>
                            @endif
                        </x-nav-link>
                    @endif

                    @if (! Auth::user()->isPetugas() && Route::has('contact-petugas.create'))
                        <x-nav-link :href="route('contact-petugas.create')" :active="request()->routeIs('contact-petugas.*')">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                                Hubungi Petugas
                            </span>
                        </x-nav-link>
                    @endif
                </nav>
            </div>

            <div>
                <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Umum
                </div>
                <nav class="space-y-1">
                    <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil Akun
                        </span>
                    </x-nav-link>

                    <x-nav-link :href="url('/')" :active="false">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Beranda Portal
                        </span>
                    </x-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium text-rose-600 hover:bg-rose-50 transition"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>
        </div>
    </div>

    {{-- Kartu Identitas Kampus UNIB di Bawah Sidebar --}}
    <div class="p-4">
        <div class="relative overflow-hidden rounded-2xl bg-[#0b234d] text-white p-4 shadow-md">
            <img
                src="{{ asset('images/kampus-tugu.jpg') }}"
                alt="Tugu UNIB"
                class="absolute inset-0 w-full h-full object-cover opacity-35"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#071836] via-[#0b234d]/85 to-[#0b234d]/65"></div>
            <div class="relative z-10 space-y-2.5">
                <div class="inline-flex items-center gap-2">
                    <div class="bg-white p-1 rounded-md">
                        <x-application-logo class="w-5 h-5" />
                    </div>
                    <span class="text-xs font-bold tracking-wide text-amber-300">UNIB SMART CAMPUS</span>
                </div>
                <div class="text-sm font-bold leading-snug">
                    Layanan Cepat Fasilitas Fakultas
                </div>
                @can('create', \App\Models\Report::class)
                    <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center w-full py-2 px-3 rounded-xl bg-amber-400 text-slate-950 text-xs font-bold hover:bg-amber-300 transition">
                        + Lapor Kerusakan
                    </a>
                @else
                    <a href="{{ route('reports.index', ['status' => 'baru']) }}" class="inline-flex items-center justify-center w-full py-2 px-3 rounded-xl bg-amber-400 text-slate-950 text-xs font-bold hover:bg-amber-300 transition">
                        Cek Tiket Baru
                    </a>
                @endcan
            </div>
        </div>
    </div>
</aside>
