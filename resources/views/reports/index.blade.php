@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    {{ Auth::user()->isPetugas() ? 'Daftar Semua Laporan Fasilitas' : 'Daftar Laporan Saya' }}
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Menampilkan {{ $reports->total() }} tiket laporan fasilitas kampus
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (Auth::user()->isPetugas() && Route::has('recapitulation.index'))
                    <a href="{{ route('recapitulation.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                        Rekapitulasi &amp; CSV
                    </a>
                @endif
                @can('create', Report::class)
                    <a href="{{ route('reports.create') }}" class="inline-flex items-center px-4 py-2.5 bg-[#0b234d] border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] shadow-sm transition">
                        + Buat Laporan Baru
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Filter Laporan --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-5">
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    <div>
                        <x-input-label for="filter_search" value="Kata Kunci" />
                        <x-text-input
                            id="filter_search"
                            name="search"
                            type="text"
                            :value="$filters['search'] ?? ''"
                            placeholder="Judul / deskripsi..."
                            class="mt-1 block w-full"
                        />
                    </div>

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
                        <select id="filter_priority" name="priority" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Prioritas</option>
                            @foreach (Report::PRIORITY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['priority'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="filter_category" value="Kategori" />
                        <select id="filter_category" name="category" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach (Report::CATEGORY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="filter_location_id" value="Lokasi" />
                        <select id="filter_location_id" name="location_id" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                                    {{ $location->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button class="w-full justify-center rounded-full py-2.5">Filter</x-primary-button>
                        @if (collect($filters)->filter()->isNotEmpty())
                            <a href="{{ route('reports.index') }}" class="inline-flex items-center px-3.5 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Laporan --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/90">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50/90">
                            <tr>
                                <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Tiket</th>
                                <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Judul &amp; Lokasi</th>
                                <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Kategori</th>
                                <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Prioritas</th>
                                <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Status</th>
                                @if (Auth::user()->isPetugas())
                                    <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Pelapor</th>
                                @endif
                                <th class="px-5 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Tanggal</th>
                                <th class="px-5 py-3.5 text-right font-bold text-xs uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($reports as $report)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-500 whitespace-nowrap">
                                        #{{ $report->id }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('reports.show', $report) }}" class="font-semibold text-slate-900 hover:text-[#0b234d] transition">
                                                {{ $report->title }}
                                            </a>
                                            @if ($report->photo_path)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                    Foto
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            {{ $report->location->full_name }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-blue-50 text-[#0b234d] border border-blue-100">
                                            {{ Report::CATEGORY_LABELS[$report->category] ?? $report->category }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <x-priority-badge :priority="$report->priority" />
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <x-status-badge :status="$report->status" />
                                    </td>
                                    @if (Auth::user()->isPetugas())
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-2">
                                                <span class="w-7 h-7 rounded-full bg-blue-50 text-[#0b234d] text-[11px] font-bold flex items-center justify-center border border-blue-100">
                                                    {{ strtoupper(mb_substr($report->user->name, 0, 2)) }}
                                                </span>
                                                <span class="text-slate-700 font-medium">{{ $report->user->name }}</span>
                                            </div>
                                        </td>
                                    @endif
                                    <td class="px-5 py-4 text-slate-500 whitespace-nowrap text-xs">
                                        {{ $report->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('reports.show', $report) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-[#0b234d] hover:bg-[#0b234d] hover:text-white text-xs font-semibold transition">
                                            Detail
                                        </a>
                                        @can('update', $report)
                                            <a href="{{ route('reports.edit', $report) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-800 hover:bg-amber-400 hover:text-slate-950 text-xs font-semibold transition">
                                                Edit
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isPetugas() ? 8 : 7 }}" class="px-6 py-12 text-center text-slate-500">
                                        <div class="font-semibold text-slate-700">Belum ada laporan yang sesuai</div>
                                        <div class="text-xs text-slate-400 mt-1">Coba ubah filter pencarian atau buat laporan fasilitas baru.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($reports->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
