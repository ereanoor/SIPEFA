<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
            Edit Lokasi: {{ $location->full_name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200/90 p-6 sm:p-8">
                <form method="POST" action="{{ route('locations.update', $location) }}">
                    @csrf
                    @method('PUT')
                    @include('locations._form', ['submitLabel' => 'Perbarui Lokasi'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
