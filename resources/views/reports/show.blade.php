@use('App\Models\Report')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-mono font-semibold text-[#0b234d] bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-full">
                    Tiket #{{ $report->id }}
                </div>
                <h2 class="mt-1.5 font-extrabold text-xl text-slate-900 leading-tight">
                    {{ $report->title }}
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                    Kembali
                </a>

                @can('update', $report)
                    <a href="{{ route('reports.edit', $report) }}" class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-full font-bold text-xs text-slate-950 uppercase tracking-widest hover:bg-amber-300 transition">
                        Edit Laporan
                    </a>
                @endcan

                @if (! Auth::user()->isPetugas() && Route::has('contact-petugas.create'))
                    <a href="{{ route('contact-petugas.create', ['report_id' => $report->id]) }}" class="inline-flex items-center px-4 py-2 bg-[#0b234d] border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-[#153e85] transition">
                        Hubungi Petugas
                    </a>
                @endif

                @can('delete', $report)
                    <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('Yakin ingin membatalkan laporan #{{ $report->id }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-600 border border-transparent rounded-full font-bold text-xs text-white uppercase tracking-widest hover:bg-rose-700 transition">
                            Batalkan Laporan
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($report->duplicateOf)
                <div class="rounded-2xl bg-amber-50 border border-amber-300 p-4 text-sm text-amber-950 flex items-center gap-3 shadow-sm">
                    <span class="w-7 h-7 rounded-full bg-amber-400 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0">!</span>
                    <div>
                        Laporan ini ditandai sebagai duplikat dan digabung ke
                        <a href="{{ route('reports.show', $report->duplicateOf) }}" class="font-bold underline hover:text-[#0b234d]">
                            Laporan #{{ $report->duplicateOf->id }} ({{ $report->duplicateOf->title }})
                        </a>.
                    </div>
                </div>
            @endif

            {{-- Ringkasan Detail Tiket --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <x-status-badge :status="$report->status" />
                        <x-priority-badge :priority="$report->priority" />
                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#0b234d] border border-blue-100">
                            {{ Report::CATEGORY_LABELS[$report->category] ?? $report->category }}
                        </span>
                    </div>
                    <span class="text-xs text-slate-400">
                        Diperbarui {{ $report->updated_at->format('d M Y, H:i') }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm bg-slate-50/80 rounded-xl border border-slate-100 p-4">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pelapor</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $report->user->name }}</dd>
                        <dd class="text-xs text-slate-500">{{ $report->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Lokasi Fasilitas</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $report->location->building }}</dd>
                        <dd class="text-xs text-slate-500">{{ $report->location->room }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Waktu Dilaporkan</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $report->created_at->format('d M Y') }}</dd>
                        <dd class="text-xs text-slate-500">Pukul {{ $report->created_at->format('H:i') }} WIB</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pembaruan</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $report->reportUpdates->count() }} Aktivitas</dd>
                        <dd class="text-xs text-slate-500">Tercatat kronologis</dd>
                    </div>
                </dl>

                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Deskripsi Kerusakan</h3>
                    <p class="mt-2 text-slate-800 whitespace-pre-line leading-relaxed text-sm sm:text-base">{{ $report->description }}</p>
                </div>

                @if ($report->photo_path)
                    <div class="border-t border-slate-100 pt-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Bukti Foto Kerusakan</h3>
                            <a href="{{ $report->photoUrl() }}" target="_blank" rel="noopener" class="text-xs font-semibold text-[#0b234d] hover:underline">
                                Buka Ukuran Penuh
                            </a>
                        </div>
                        <a href="{{ $report->photoUrl() }}" target="_blank" rel="noopener" class="inline-block overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 shadow-xs hover:shadow-md transition">
                            <img
                                src="{{ $report->photoUrl() }}"
                                alt="Bukti foto laporan #{{ $report->id }}"
                                class="max-h-80 w-auto object-contain"
                            />
                        </a>
                    </div>
                @endif

                @if ($report->duplicates->isNotEmpty())
                    <div class="border-t border-slate-100 pt-5">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Laporan Duplikat yang Digabung</h3>
                        <ul class="mt-2.5 space-y-2 text-sm text-slate-700">
                            @foreach ($report->duplicates as $dup)
                                <li class="flex items-center justify-between bg-slate-50 rounded-xl px-3.5 py-2 border border-slate-100">
                                    <a href="{{ route('reports.show', $dup) }}" class="font-semibold text-[#0b234d] hover:underline">
                                        #{{ $dup->id }} — {{ $dup->title }}
                                    </a>
                                    <span class="text-xs text-slate-500">{{ $dup->user->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Panel Tindak Lanjut Petugas --}}
            @can('updateStatus', $report)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-6">
                        <h3 class="text-base font-bold text-[#0b234d]">Tindak Lanjut Petugas</h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Setiap perubahan status otomatis dicatat ke dalam riwayat laporan.
                        </p>

                        @if ($report->isFinalStatus())
                            <div class="mt-3 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs text-emerald-800">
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
                                        class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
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
                                        class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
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
                                    class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
                                    placeholder="Tuliskan hasil verifikasi, progres perbaikan, atau alasan penolakan..."
                                >{{ old('note') }}</textarea>
                                <x-input-error :messages="$errors->get('note')" class="mt-1" />
                            </div>

                            <div class="flex justify-end">
                                <x-primary-button class="rounded-full px-5 py-2.5">
                                    Simpan Tindak Lanjut
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    @can('markDuplicate', $report)
                        <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-6 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-[#0b234d]">Tandai sebagai Duplikat</h3>
                                <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                                    Menggabungkan tiket ini ke laporan induk lain akan otomatis mengubah status laporan menjadi <strong>Ditolak</strong> dengan catatan <em>"Digabung ke laporan #ID"</em>.
                                </p>

                                @if ($report->isFinalStatus())
                                    <div class="mt-4 rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-3 text-xs text-slate-600">
                                        Laporan yang sudah berstatus <strong>Selesai</strong> tidak dapat digabung sebagai duplikat.
                                    </div>
                                @elseif ($mergeCandidates->isEmpty())
                                    <div class="mt-4 rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-3 text-xs text-slate-600">
                                        Tidak ada laporan aktif lain yang tersedia sebagai tujuan penggabungan.
                                    </div>
                                @else
                                    <form id="mark-duplicate-form" method="POST" action="{{ route('reports.duplicate.mark', $report) }}" class="mt-4 space-y-4" onsubmit="return confirm('Tandai laporan #{{ $report->id }} sebagai duplikat dan ubah statusnya menjadi Ditolak?');">
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <x-input-label for="duplicate_of" value="Pilih Laporan Induk Tujuan" />
                                            <select
                                                id="duplicate_of"
                                                name="duplicate_of"
                                                class="mt-1 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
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

                                        <div class="flex justify-end pt-2">
                                            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-amber-400 border border-transparent rounded-full font-bold text-xs text-slate-950 uppercase tracking-widest hover:bg-amber-300 transition">
                                                Gabungkan sebagai Duplikat
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endcan
                </div>
            @endcan

            {{-- Timeline Riwayat Tindak Lanjut --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200/90 p-6 sm:p-8">
                <h3 class="text-base font-bold text-[#0b234d] mb-6">Riwayat Tindak Lanjut</h3>

                <div class="relative space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse ($report->reportUpdates as $update)
                        <div class="relative pl-9">
                            <span class="absolute left-0 top-1.5 w-5 h-5 rounded-full bg-white border-4 border-[#0b234d] shadow-xs"></span>
                            <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$update->status" />
                                    <span class="text-xs text-slate-500">
                                        oleh <strong class="text-slate-800">{{ $update->user->name }}</strong>
                                        ({{ ucfirst($update->user->role) }})
                                    </span>
                                    <span class="text-xs text-slate-400 ml-auto">
                                        {{ $update->created_at->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                @if ($update->note)
                                    <p class="mt-2 text-sm text-slate-700 leading-relaxed">{{ $update->note }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 pl-6">Belum ada riwayat tindak lanjut.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
