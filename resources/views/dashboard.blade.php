@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-bold text-xl text-[#0b234d] leading-tight">
                Dashboard SIPEFA
            </h2>
            <span class="text-sm text-gray-500">
                Peran: <strong class="text-[#0b234d]">{{ ucfirst(Auth::user()->role) }}</strong>
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Banner Ringkasan Bernuansa Kampus UNIB --}}
            <div class="relative overflow-hidden rounded-2xl bg-[#0b234d] text-white shadow-md border border-blue-950">
                <img
                    src="{{ asset('images/kampus-aerial.jpg') }}"
                    alt="Kampus Universitas Bengkulu"
                    class="absolute inset-0 w-full h-full object-cover object-center opacity-30"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-[#071836]/95 via-[#0b234d]/85 to-[#0b234d]/70"></div>

                <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div class="hidden sm:flex shrink-0 bg-white p-1.5 rounded-xl shadow">
                            <x-application-logo class="w-12 h-12" />
                        </div>
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-400/20 text-amber-300 border border-amber-300/30">
                                Universitas Bengkulu &bull; Portal Layanan Fasilitas
                            </span>
                            <h3 class="mt-2 text-xl sm:text-2xl font-bold text-white">
                                Selamat datang, {{ Auth::user()->name }}
                            </h3>
                            <p class="mt-1.5 text-sm text-blue-100/90 max-w-2xl">
                                @if (Auth::user()->isPetugas())
                                    Ringkasan seluruh tiket laporan fasilitas fakultas. Total <strong class="text-white">{{ $totalReports }}</strong> laporan terdaftar, dengan <strong class="text-amber-300">{{ $highPriorityActive }}</strong> laporan aktif berprioritas tinggi dan <strong class="text-white">{{ $totalLocations }}</strong> lokasi.
                                @else
                                    Ringkasan laporan fasilitas yang Anda kirimkan. Total <strong class="text-white">{{ $totalReports }}</strong> laporan Anda tercatat di sistem.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 shrink-0">
                        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white/10 border border-white/25 rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-white/20 transition">
                            {{ Auth::user()->isPetugas() ? 'Semua Laporan' : 'Laporan Saya' }}
                        </a>
                        @can('create', Report::class)
                            <a href="{{ route('reports.create') }}" class="inline-flex items-center px-4 py-2.5 bg-amber-400 border border-transparent rounded-lg font-bold text-xs text-slate-950 uppercase tracking-widest hover:bg-amber-300 shadow transition">
                                + Buat Laporan
                            </a>
                        @endcan
                        @can('viewAny', \App\Models\Location::class)
                            <a href="{{ route('locations.index') }}" class="inline-flex items-center px-4 py-2.5 bg-amber-400 border border-transparent rounded-lg font-bold text-xs text-slate-950 uppercase tracking-widest hover:bg-amber-300 shadow transition">
                                Kelola Lokasi
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- Kartu Jumlah per Status --}}
            @php
                $cardStyles = [
                    Report::STATUS_BARU => ['border' => 'border-sky-200 border-t-4 border-t-sky-500', 'text' => 'text-sky-700', 'bg' => 'bg-sky-50'],
                    Report::STATUS_DIPROSES => ['border' => 'border-amber-200 border-t-4 border-t-amber-500', 'text' => 'text-amber-700', 'bg' => 'bg-amber-50'],
                    Report::STATUS_SELESAI => ['border' => 'border-emerald-200 border-t-4 border-t-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50'],
                    Report::STATUS_DITOLAK => ['border' => 'border-rose-200 border-t-4 border-t-rose-500', 'text' => 'text-rose-700', 'bg' => 'bg-rose-50'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach (Report::STATUSES as $status)
                    @php
                        $style = $cardStyles[$status];
                    @endphp
                    <a href="{{ route('reports.index', ['status' => $status]) }}" class="block bg-white rounded-xl border {{ $style['border'] }} p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-600">
                                Status {{ Report::STATUS_LABELS[$status] }}
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $style['bg'] }} {{ $style['text'] }}">
                                {{ strtoupper($status) }}
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-extrabold {{ $style['text'] }}">
                            {{ $statusCounts[$status] ?? 0 }}
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Klik untuk melihat daftar laporan</p>
                    </a>
                @endforeach
            </div>

            {{-- Daftar Laporan Terbaru / Prioritas Antrean --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-slate-50/70">
                    <h3 class="text-base font-bold text-[#0b234d]">
                        {{ Auth::user()->isPetugas() ? 'Antrean & Laporan Terbaru' : 'Laporan Terbaru Anda' }}
                    </h3>
                    <a href="{{ route('reports.index') }}" class="text-sm text-[#0b234d] hover:underline font-semibold">
                        Lihat semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Tiket</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Judul &amp; Lokasi</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Prioritas</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                                @if (Auth::user()->isPetugas())
                                    <th class="px-6 py-3 text-left font-semibold text-gray-600">Pelapor</th>
                                @endif
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($recentReports as $report)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-mono text-xs text-gray-500">#{{ $report->id }}</td>
                                    <td class="px-6 py-3">
                                        <div class="font-medium text-gray-900">{{ $report->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $report->location->full_name }}</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <x-priority-badge :priority="$report->priority" />
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <x-status-badge :status="$report->status" />
                                    </td>
                                    @if (Auth::user()->isPetugas())
                                        <td class="px-6 py-3 text-gray-700 whitespace-nowrap">{{ $report->user->name }}</td>
                                    @endif
                                    <td class="px-6 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('reports.show', $report) }}" class="text-[#0b234d] hover:underline font-semibold">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isPetugas() ? 6 : 5 }}" class="px-6 py-6 text-center text-gray-500">
                                        Belum ada laporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
