<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                Tambah Akun Pengguna
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                Daftarkan akun pelapor (mahasiswa/dosen) atau petugas baru
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/90 p-6 sm:p-8">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    @include('users._form', ['submitLabel' => 'Simpan Akun'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
