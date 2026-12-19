@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="text-xs font-mono text-gray-500">Tiket #{{ $report->id }}</div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $report->title }}
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    Kembali
                </a>

                @can('update', $report)
                    <a href="{{ route('reports.edit', $report) }}" class="inline-flex items-center px-3 py-2 bg-amber-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-600">
                        Edit Laporan
                    </a>
                @endcan

                @can('delete', $report)
                    <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('Yakin ingin membatalkan laporan #{{ $report->id }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-rose-700">
                            Batalkan Laporan
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($report->duplicateOf)
                <div class="rounded-lg bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                    Laporan ini ditandai sebagai duplikat dan digabung ke
                    <a href="{{ route('reports.show', $report->duplicateOf) }}" class="font-semibold underline hover:text-amber-700">
                        Laporan #{{ $report->duplicateOf->id }} ({{ $report->duplicateOf->title }})
                    </a>.
                </div>
            @endif

            {{-- Detail Laporan --}}
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200 p-6 space-y-6">
                <div class="flex flex-wrap items-center gap-3">
                    <x-status-badge :status="$report->status" />
                    <x-priority-badge :priority="$report->priority" />
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                        {{ Report::CATEGORY_LABELS[$report->category] ?? $report->category }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm border-t border-b border-gray-100 py-4">
                    <div>
                        <dt class="text-gray-500">Pelapor</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $report->user->name }} ({{ $report->user->email }})</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Lokasi Fasilitas</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $report->location->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Waktu Dilaporkan</dt>
                        <dd class="mt-1 text-gray-900">{{ $report->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Terakhir Diperbarui</dt>
                        <dd class="mt-1 text-gray-900">{{ $report->updated_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>

                <div>
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Deskripsi Kerusakan</h3>
                    <p class="mt-2 text-gray-800 whitespace-pre-line leading-relaxed">{{ $report->description }}</p>
                </div>

                @if ($report->duplicates->isNotEmpty())
                    <div class="border-t border-gray-100 pt-4">
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Laporan Duplikat yang Digabung</h3>
                        <ul class="mt-2 space-y-1 text-sm text-gray-700 list-disc list-inside">
                            @foreach ($report->duplicates as $dup)
                                <li>
                                    <a href="{{ route('reports.show', $dup) }}" class="text-indigo-600 hover:underline">
                                        #{{ $dup->id }} — {{ $dup->title }}
                                    </a>
                                    <span class="text-xs text-gray-500">({{ $dup->user->name }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Panel Tindak Lanjut Petugas --}}
            @can('updateStatus', $report)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200 p-6">
                        <h3 class="text-base font-semibold text-gray-900">Tindak Lanjut Petugas</h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Setiap perubahan status otomatis dicatat ke dalam riwayat laporan.
                        </p>

                        @if ($report->isFinalStatus())
                            <div class="mt-3 rounded-md bg-emerald-50 border border-emerald-200 px-3 py-2 text-xs text-emerald-800">
                                Laporan ini sudah berstatus <strong>Selesai</strong>. Sesuai aturan bisnis, status tidak dapat diubah mundur.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('reports.status.update', $report) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="petugas_status" value="Status" />
                                    <select
                                        id="petugas_status"
                                        name="status"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                        required
                                    >
                                        @foreach (Report::STATUS_LABELS as $value => $label)
                                            @if ($report->canTransitionTo($value))
                                                <option value="{{ $value }}" @selected(old('status', $report->status) === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label for="petugas_priority" value="Prioritas" />
                                    <select
                                        id="petugas_priority"
                                        name="priority"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                        required
                                    >
                                        @foreach (Report::PRIORITY_LABELS as $value => $label)
                                            <option value="{{ $value }}" @selected(old('priority', $report->priority) === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('priority')" class="mt-1" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="petugas_note" value="Catatan Tindak Lanjut" />
                                <textarea
                                    id="petugas_note"
                                    name="note"
                                    rows="3"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                    placeholder="Tuliskan hasil verifikasi, progres perbaikan, atau alasan penolakan..."
                                >{{ old('note') }}</textarea>
                                <x-input-error :messages="$errors->get('note')" class="mt-1" />
                            </div>

                            <div class="flex justify-end">
                                <x-primary-button>
                                    Simpan Tindak Lanjut
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    @can('markDuplicate', $report)
                        <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200 p-6">
                            <h3 class="text-base font-semibold text-gray-900">Tandai sebagai Duplikat</h3>
                            <p class="mt-1 text-xs text-gray-500">
                                Menggabungkan tiket ini ke laporan induk lain akan otomatis mengubah status laporan menjadi <strong>Ditolak</strong> dengan catatan <em>"Digabung ke laporan #ID"</em>.
                            </p>

                            @if ($report->isFinalStatus())
                                <div class="mt-4 rounded-md bg-gray-50 border border-gray-200 px-3 py-3 text-xs text-gray-600">
                                    Laporan yang sudah berstatus <strong>Selesai</strong> tidak dapat digabung sebagai duplikat.
                                </div>
                            @elseif ($mergeCandidates->isEmpty())
                                <div class="mt-4 rounded-md bg-gray-50 border border-gray-200 px-3 py-3 text-xs text-gray-600">
                                    Tidak ada laporan aktif lain yang tersedia sebagai tujuan penggabungan.
                                </div>
                            @else
                                <form method="POST" action="{{ route('reports.duplicate.mark', $report) }}" class="mt-4 space-y-4" onsubmit="return confirm('Tandai laporan #{{ $report->id }} sebagai duplikat dan ubah statusnya menjadi Ditolak?');">
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <x-input-label for="duplicate_of" value="Pilih Laporan Induk Tujuan" />
                                        <select
                                            id="duplicate_of"
                                            name="duplicate_of"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                            required
                                        >
                                            <option value="">-- Pilih Laporan Induk --</option>
                                            @foreach ($mergeCandidates as $candidate)
                                                <option value="{{ $candidate->id }}" @selected((string) old('duplicate_of', $report->duplicate_of) === (string) $candidate->id)>
                                                    #{{ $candidate->id }} — {{ \Illuminate\Support\Str::limit($candidate->title, 50) }} [{{ $candidate->location->room }} | {{ Report::STATUS_LABELS[$candidate->status] }}]
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('duplicate_of')" class="mt-1" />
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700">
                                            Gabungkan sebagai Duplikat
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endcan
                </div>
            @endcan

            {{-- Riwayat Tindak Lanjut --}}
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Riwayat Tindak Lanjut</h3>

                <div class="space-y-4">
                    @forelse ($report->reportUpdates as $update)
                        <div class="flex items-start gap-4 border-l-2 border-indigo-200 pl-4 py-1">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$update->status" />
                                    <span class="text-xs text-gray-500">
                                        dicatat oleh <strong class="text-gray-700">{{ $update->user->name }}</strong>
                                        ({{ ucfirst($update->user->role) }})
                                    </span>
                                    <span class="text-xs text-gray-400">
                                        &bull; {{ $update->created_at->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                @if ($update->note)
                                    <p class="mt-1.5 text-sm text-gray-700">{{ $update->note }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada riwayat tindak lanjut.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
