<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                Edit Laporan #{{ $report->id }}
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                Perubahan hanya dapat dilakukan selama status laporan masih Menunggu Verifikasi.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/90 p-6 sm:p-8">
                <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('reports._form', ['submitLabel' => 'Simpan Perubahan'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
