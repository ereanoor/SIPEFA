@use('App\Models\User')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Manajemen Akun Pengguna
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Kelola akun pelapor (mahasiswa/dosen) dan akun petugas pengelola fasilitas
                </p>
            </div>
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2.5 bg-[#0b234d] border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] shadow-sm transition">
                + Tambah Akun
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Filter & Pencarian --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-5">
                <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <x-input-label for="search" value="Nama atau Email" />
                        <x-text-input
                            id="search"
                            type="text"
                            name="search"
                            :value="$search"
                            placeholder="Cari nama atau email..."
                            class="mt-1 block w-full"
                        />
                    </div>

                    <div>
                        <x-input-label for="role" value="Filter Peran" />
                        <select id="role" name="role" class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm">
                            <option value="">Semua Peran</option>
                            <option value="{{ User::ROLE_PETUGAS }}" @selected($roleFilter === User::ROLE_PETUGAS)>Petugas</option>
                            <option value="{{ User::ROLE_PELAPOR }}" @selected($roleFilter === User::ROLE_PELAPOR)>Pelapor</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button class="rounded-full px-5 py-2.5">Cari</x-primary-button>
                        @if ($search !== '' || $roleFilter !== '')
                            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Akun --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/90">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50/90">
                            <tr>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Pengguna</th>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Email</th>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Peran</th>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Jumlah Laporan</th>
                                <th class="px-6 py-3.5 text-left font-bold text-xs uppercase tracking-wider text-slate-500">Terdaftar</th>
                                <th class="px-6 py-3.5 text-right font-bold text-xs uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($users as $account)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full {{ $account->isPetugas() ? 'bg-[#0b234d] text-amber-300' : 'bg-blue-50 text-[#0b234d] border border-blue-100' }} text-xs font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(mb_substr($account->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-slate-900">
                                                    {{ $account->name }}
                                                    @if (Auth::id() === $account->id)
                                                        <span class="ml-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">Anda</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $account->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $account->isPetugas() ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-blue-50 text-[#0b234d] border border-blue-100' }}">
                                            {{ ucfirst($account->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                        {{ $account->reports_count }} tiket
                                    </td>
                                    <td class="px-6 py-4 text-slate-500 text-xs whitespace-nowrap">
                                        {{ $account->created_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('users.edit', $account) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-800 hover:bg-amber-400 hover:text-slate-950 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        @if (Auth::id() !== $account->id)
                                            <form method="POST" action="{{ route('users.destroy', $account) }}" class="inline" onsubmit="return confirm('Hapus akun {{ $account->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white text-xs font-semibold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                        Belum ada akun pengguna yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
