@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard SIPEFA
            </h2>
            <span class="text-sm text-gray-500">
                Peran: <strong class="text-gray-800">{{ ucfirst(Auth::user()->role) }}</strong>
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Banner Ringkasan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Selamat datang, {{ Auth::user()->name }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-600">
                            @if (Auth::user()->isPetugas())
                                Ringkasan seluruh tiket laporan fasilitas fakultas. Total <strong>{{ $totalReports }}</strong> laporan terdaftar, dengan <strong>{{ $highPriorityActive }}</strong> laporan aktif berprioritas tinggi dan <strong>{{ $totalLocations }}</strong> lokasi.
                            @else
                                Ringkasan laporan fasilitas yang Anda kirimkan. Total <strong>{{ $totalReports }}</strong> laporan Anda tercatat di sistem.
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 shrink-0">
                        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                            {{ Auth::user()->isPetugas() ? 'Semua Laporan' : 'Laporan Saya' }}
                        </a>
                        @can('create', Report::class)
                            <a href="{{ route('reports.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                + Buat Laporan
                            </a>
                        @endcan
                        @can('viewAny', \App\Models\Location::class)
                            <a href="{{ route('locations.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                Kelola Lokasi
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- Kartu Jumlah per Status --}}
            @php
                $cardStyles = [
                    Report::STATUS_BARU => ['border' => 'border-sky-200', 'text' => 'text-sky-700', 'bg' => 'bg-sky-50'],
                    Report::STATUS_DIPROSES => ['border' => 'border-amber-200', 'text' => 'text-amber-700', 'bg' => 'bg-amber-50'],
                    Report::STATUS_SELESAI => ['border' => 'border-emerald-200', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50'],
                    Report::STATUS_DITOLAK => ['border' => 'border-rose-200', 'text' => 'text-rose-700', 'bg' => 'bg-rose-50'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach (Report::STATUSES as $status)
                    @php
                        $style = $cardStyles[$status];
                    @endphp
                    <a href="{{ route('reports.index', ['status' => $status]) }}" class="block bg-white rounded-lg border {{ $style['border'] }} p-5 shadow-sm hover:shadow transition">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-600">
                                Status {{ Report::STATUS_LABELS[$status] }}
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $style['bg'] }} {{ $style['text'] }}">
                                {{ strtoupper($status) }}
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-bold {{ $style['text'] }}">
                            {{ $statusCounts[$status] ?? 0 }}
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Klik untuk melihat daftar laporan</p>
                    </a>
                @endforeach
            </div>

            {{-- Daftar Laporan Terbaru / Prioritas Antrean --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900">
                        {{ Auth::user()->isPetugas() ? 'Antrean & Laporan Terbaru' : 'Laporan Terbaru Anda' }}
                    </h3>
                    <a href="{{ route('reports.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">
                        Lihat semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Tiket</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Judul & Lokasi</th>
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
                                <tr class="hover:bg-gray-50">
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
                                        <a href="{{ route('reports.show', $report) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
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
