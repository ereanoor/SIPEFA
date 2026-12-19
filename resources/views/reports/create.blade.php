@php
    $duplicateCandidates = session('duplicate_candidates', []);
    $hasDuplicateWarning = session('duplicate_warning', false) && ! empty($duplicateCandidates);
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Laporan Fasilitas Rusak
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6"
                x-data="duplicateDetector({
                    endpoint: '{{ route('reports.check-duplicates') }}',
                    initialLocationId: '{{ old('location_id', '') }}',
                    initialCategory: '{{ old('category', '') }}',
                    serverWarningVisible: {{ $hasDuplicateWarning ? 'true' : 'false' }},
                })"
                x-init="init()"
            >
                <form method="POST" action="{{ route('reports.store') }}" class="space-y-5">
                    @csrf

                    @include('reports._form', [
                        'enableDuplicateCheck' => true,
                        'submitLabel' => 'Kirim Laporan',
                    ])

                    {{-- Peringatan real-time saat pelapor memilih lokasi & kategori --}}
                    <div
                        x-cloak
                        x-show="matches.length > 0 && !serverWarningVisible"
                        class="rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900"
                        role="alert"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-semibold text-amber-900">Laporan serupa sudah ada</h3>
                                <p class="mt-1 text-xs text-amber-800">
                                    Ditemukan laporan aktif dengan lokasi dan kategori yang sama dalam {{ config('sipefa.duplicate_window_days', 7) }} hari terakhir:
                                </p>
                            </div>
                            <span x-show="loading" class="text-xs text-amber-700">Memeriksa...</span>
                        </div>

                        <ul class="mt-3 space-y-2">
                            <template x-for="item in matches" :key="item.id">
                                <li class="rounded-md bg-white/80 border border-amber-200 px-3 py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                    <div>
                                        <span class="font-medium text-gray-900" x-text="'#' + item.id + ' — ' + item.title"></span>
                                        <div class="text-xs text-gray-600">
                                            Tanggal: <span x-text="item.created_at"></span>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center self-start sm:self-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800" x-text="item.status_label"></span>
                                </li>
                            </template>
                        </ul>

                        <p class="mt-3 text-xs text-amber-800">
                            Anda dapat membatalkan jika kerusakan yang dimaksud sama, atau tetap mengirim laporan setelah meninjau daftar di atas.
                        </p>
                    </div>

                    {{-- Peringatan konfirmasi saat submit bila terdeteksi laporan ganda --}}
                    @if ($hasDuplicateWarning)
                        <div x-show="serverWarningVisible" class="rounded-lg border-2 border-amber-400 bg-amber-50 p-5 text-sm text-amber-950" role="alert">
                            <h3 class="text-base font-bold text-amber-900">Laporan serupa sudah ada</h3>
                            <p class="mt-1 text-amber-800">
                                Sistem menemukan laporan aktif dengan lokasi dan kategori yang sama dalam {{ config('sipefa.duplicate_window_days', 7) }} hari terakhir. Pastikan laporan Anda bukan duplikat sebelum melanjutkan:
                            </p>

                            <ul class="mt-3 space-y-2">
                                @foreach ($duplicateCandidates as $candidate)
                                    <li class="rounded-md bg-white border border-amber-200 px-3.5 py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <div>
                                            <div class="font-semibold text-gray-900">
                                                #{{ $candidate['id'] }} — {{ $candidate['title'] }}
                                            </div>
                                            <div class="text-xs text-gray-600">
                                                Tanggal: {{ $candidate['created_at'] }}
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center self-start sm:self-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            {{ $candidate['status_label'] }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-5 flex flex-wrap items-center justify-end gap-3">
                                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                    Batal
                                </a>
                                <button
                                    type="submit"
                                    name="force_submit"
                                    value="1"
                                    class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700"
                                >
                                    Tetap kirim laporan
                                </button>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <script>
        function duplicateDetector(config) {
            return {
                endpoint: config.endpoint,
                locationId: config.initialLocationId,
                category: config.initialCategory,
                serverWarningVisible: config.serverWarningVisible,
                matches: [],
                loading: false,

                init() {
                    if (this.locationId && this.category) {
                        this.checkDuplicates();
                    }
                },

                async checkDuplicates() {
                    if (!this.locationId || !this.category) {
                        this.matches = [];
                        return;
                    }

                    this.serverWarningVisible = false;
                    this.loading = true;

                    try {
                        const params = new URLSearchParams({
                            location_id: this.locationId,
                            category: this.category,
                        });
                        const response = await fetch(`${this.endpoint}?${params.toString()}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        if (response.ok) {
                            const data = await response.json();
                            this.matches = Array.isArray(data.matches) ? data.matches : [];
                        }
                    } catch (e) {
                        this.matches = [];
                    } finally {
                        this.loading = false;
                    }
                },
            };
        }
    </script>
</x-app-layout>
