<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Lokasi Fasilitas
            </h2>
            <a href="{{ route('locations.create') }}" class="inline-flex items-center px-4 py-2 bg-[#0b234d] border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] transition">
                + Tambah Lokasi
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200 p-4 sm:p-6">
                <form method="GET" action="{{ route('locations.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <x-text-input
                        type="text"
                        name="search"
                        :value="$search"
                        placeholder="Cari gedung atau ruangan..."
                        class="w-full sm:max-w-sm"
                    />
                    <div class="flex gap-2">
                        <x-primary-button>Cari</x-primary-button>
                        @if ($search !== '')
                            <a href="{{ route('locations.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Gedung</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Ruangan / Area</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Jumlah Laporan</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($locations as $location)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $location->building }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $location->room }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $location->reports_count }}</td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('locations.edit', $location) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('locations.destroy', $location) }}" class="inline" onsubmit="return confirm('Hapus lokasi {{ $location->full_name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada data lokasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($locations->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $locations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
