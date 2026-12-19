<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Data Lokasi Fasilitas
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Daftar gedung, ruang kuliah, dan laboratorium Universitas Bengkulu
                </p>
            </div>
            <a href="{{ route('locations.create') }}" class="inline-flex items-center px-4 py-2.5 bg-[#0b234d] border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] shadow-sm transition">
                + Tambah Lokasi
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-5">
                <form method="GET" action="{{ route('locations.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <x-text-input
                        type="text"
                        name="search"
                        :value="$search"
                        placeholder="Cari gedung atau ruangan..."
                        class="w-full sm:max-w-sm"
                    />
                    <div class="flex gap-2">
                        <x-primary-button class="rounded-full px-5 py-2.5">Cari</x-primary-button>
                        @if ($search !== '')
                            <a href="{{ route('locations.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/90">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50/90">
                            <tr>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Gedung</th>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Ruangan / Area</th>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Jumlah Laporan</th>
                                <th class="px-6 py-3.5 text-right font-bold text-xs uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($locations as $location)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $location->building }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $location->room }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#0b234d] border border-blue-100">
                                            {{ $location->reports_count }} tiket
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('locations.edit', $location) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-800 hover:bg-amber-400 hover:text-slate-950 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('locations.destroy', $location) }}" class="inline" onsubmit="return confirm('Hapus lokasi {{ $location->full_name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                        Belum ada data lokasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($locations->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $locations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
