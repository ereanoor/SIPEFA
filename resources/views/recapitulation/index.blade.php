@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Rekapitulasi Data Kerusakan Fasilitas
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Ringkasan riwayat kerusakan per lokasi dan kategori untuk evaluasi pengelola sarana prasarana.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition"
                >
                    Cetak / PDF
                </button>
                <a
                    href="{{ route('recapitulation.export', array_filter($filters)) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#0b234d] border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] shadow-sm transition"
                >
                    Unduh Rekap CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Filter Periode & Atribut --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-5 print:hidden">
                <form method="GET" action="{{ route('recapitulation.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    <div>
                        <x-input-label for="start_date" value="Dari Tanggal" />
                        <x-text-input id="start_date" name="start_date" type="date" :value="$filters['start_date'] ?? ''" class="mt-1 block w-full" />
                    </div>

                    <div>
                        <x-input-label for="end_date" value="Sampai Tanggal" />
                        <x-text-input id="end_date" name="end_date" type="date" :value="$filters['end_date'] ?? ''" class="mt-1 block w-full" />
                    </div>

                    <div>
                        <x-input-label for="location_id" value="Lokasi" />
                        <select id="location_id" name="location_id" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                                    {{ $location->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="category" value="Kategori" />
                        <select id="category" name="category" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach (Report::CATEGORY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Status</option>
                            @foreach (Report::STATUS_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button class="w-full justify-center rounded-full py-2.5">Terapkan</x-primary-button>
                        @if (collect($filters)->filter()->isNotEmpty())
                            <a href="{{ route('recapitulation.index') }}" class="inline-flex items-center px-3.5 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Ringkasan KPI Rekapitulasi --}}
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="rounded-2xl bg-[#0b234d] text-white p-5 shadow-sm">
                    <div class="text-xs font-semibold text-blue-100 uppercase tracking-wider">Total Laporan</div>
                    <div class="mt-2 text-3xl font-extrabold">{{ $totalReports }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tiket Aktif</div>
                    <div class="mt-2 text-3xl font-extrabold text-amber-600">{{ $activeCount }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Selesai</div>
                    <div class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $completedCount }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tingkat Tuntas</div>
                    <div class="mt-2 text-3xl font-extrabold text-[#0b234d]">{{ $completionRate }}%</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm col-span-2 lg:col-span-1">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Duplikat Digabung</div>
                    <div class="mt-2 text-3xl font-extrabold text-rose-600">{{ $mergedCount }}</div>
                </div>
            </div>

            {{-- Agregasi per Lokasi dan Kategori --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-[#0b234d]">Rekap Berdasarkan Lokasi</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2.5 text-left text-xs font-bold uppercase text-slate-500">Lokasi</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-bold uppercase text-slate-500">Total</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-bold uppercase text-slate-500">Aktif</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-bold uppercase text-slate-500">Selesai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($byLocation as $row)
                                    <tr>
                                        <td class="px-4 py-2.5 font-medium text-slate-800">{{ $row['location'] }}</td>
                                        <td class="px-4 py-2.5 text-right font-bold text-slate-900">{{ $row['total'] }}</td>
                                        <td class="px-4 py-2.5 text-right text-amber-700">{{ $row['aktif'] }}</td>
                                        <td class="px-4 py-2.5 text-right text-emerald-700">{{ $row['selesai'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-xs text-slate-500">Tidak ada data pada filter ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-[#0b234d]">Rekap Berdasarkan Kategori</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2.5 text-left text-xs font-bold uppercase text-slate-500">Kategori</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-bold uppercase text-slate-500">Total</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-bold uppercase text-slate-500">Aktif</th>
                                    <th class="px-4 py-2.5 text-right text-xs font-bold uppercase text-slate-500">Selesai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($byCategory as $row)
                                    <tr>
                                        <td class="px-4 py-2.5 font-medium text-slate-800">{{ $row['label'] }}</td>
                                        <td class="px-4 py-2.5 text-right font-bold text-slate-900">{{ $row['total'] }}</td>
                                        <td class="px-4 py-2.5 text-right text-amber-700">{{ $row['aktif'] }}</td>
                                        <td class="px-4 py-2.5 text-right text-emerald-700">{{ $row['selesai'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-xs text-slate-500">Tidak ada data pada filter ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tabel Rincian Riwayat Kerusakan --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#0b234d]">Rincian Riwayat Kerusakan ({{ $totalReports }} Tiket)</h3>
                    <span class="text-xs text-slate-400">Dicetak {{ now()->format('d M Y, H:i') }} WIB</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-xs sm:text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Tiket</th>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Tanggal</th>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Lokasi</th>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Judul</th>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Kategori</th>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Prioritas</th>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($reports as $report)
                                <tr>
                                    <td class="px-4 py-3 font-mono font-semibold text-slate-600">#{{ $report->id }}</td>
                                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $report->created_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $report->location?->full_name }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-900">
                                        <a href="{{ route('reports.show', $report) }}" class="hover:text-[#0b234d] hover:underline">
                                            {{ $report->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ Report::CATEGORY_LABELS[$report->category] ?? $report->category }}</td>
                                    <td class="px-4 py-3"><x-priority-badge :priority="$report->priority" /></td>
                                    <td class="px-4 py-3"><x-status-badge :status="$report->status" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat laporan untuk filter yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
