@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ Auth::user()->isPetugas() ? 'Daftar Semua Laporan Fasilitas' : 'Daftar Laporan Saya' }}
            </h2>
            @can('create', Report::class)
                <a href="{{ route('reports.create') }}" class="inline-flex items-center px-4 py-2 bg-[#0b234d] border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] transition">
                    + Buat Laporan Baru
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Filter Laporan --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200 p-4 sm:p-6">
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    @if (! empty($filters['search']))
                        <input type="hidden" name="search" value="{{ $filters['search'] }}" />
                    @endif
                    <div>
                        <x-input-label for="filter_status" value="Status" />
                        <select id="filter_status" name="status" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Status</option>
                            @foreach (Report::STATUS_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="filter_priority" value="Prioritas" />
                        <select id="filter_priority" name="priority" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Semua Prioritas</option>
                            @foreach (Report::PRIORITY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['priority'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="filter_category" value="Kategori" />
                        <select id="filter_category" name="category" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach (Report::CATEGORY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="filter_location_id" value="Lokasi" />
                        <select id="filter_location_id" name="location_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Semua Lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                                    {{ $location->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button class="w-full justify-center">Filter</x-primary-button>
                        @if (collect($filters)->filter()->isNotEmpty())
                            <a href="{{ route('reports.index') }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Laporan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Tiket</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Judul & Lokasi</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Kategori</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Prioritas</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                @if (Auth::user()->isPetugas())
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Pelapor</th>
                                @endif
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($reports as $report)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 font-mono text-xs text-gray-500 whitespace-nowrap">
                                        #{{ $report->id }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <a href="{{ route('reports.show', $report) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                                            {{ $report->title }}
                                        </a>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            {{ $report->location->full_name }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-gray-700 whitespace-nowrap">
                                        {{ Report::CATEGORY_LABELS[$report->category] ?? $report->category }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <x-priority-badge :priority="$report->priority" />
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <x-status-badge :status="$report->status" />
                                    </td>
                                    @if (Auth::user()->isPetugas())
                                        <td class="px-4 py-4 text-gray-700 whitespace-nowrap">
                                            {{ $report->user->name }}
                                        </td>
                                    @endif
                                    <td class="px-4 py-4 text-gray-500 whitespace-nowrap text-xs">
                                        {{ $report->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-4 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('reports.show', $report) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Detail
                                        </a>
                                        @can('update', $report)
                                            <a href="{{ route('reports.edit', $report) }}" class="text-amber-600 hover:text-amber-900 font-medium">
                                                Edit
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isPetugas() ? 8 : 7 }}" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada laporan yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($reports->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
