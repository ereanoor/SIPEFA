<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                Hubungi Petugas Sarpras
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                Kirim pesan chat atau permintaan panggilan telepon agar langsung masuk ke notifikasi petugas.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Form Hubungi Petugas (Chat / Telepon) --}}
            <div
                class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8"
                x-data="{ channel: '{{ old('channel', 'chat') }}' }"
            >
                <form method="POST" action="{{ route('contact-petugas.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label value="Pilih Metode Komunikasi" />
                        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label
                                class="cursor-pointer rounded-2xl border p-4 flex items-start gap-3 transition"
                                :class="channel === 'chat' ? 'border-[#0b234d] bg-blue-50/60 ring-1 ring-[#0b234d]' : 'border-slate-200 hover:bg-slate-50'"
                            >
                                <input
                                    type="radio"
                                    name="channel"
                                    value="chat"
                                    x-model="channel"
                                    class="mt-1 text-[#0b234d] focus:ring-[#0b234d]"
                                />
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Chat / Pesan Cepat</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Kirim pesan teks langsung ke panel notifikasi petugas.</div>
                                </div>
                            </label>

                            <label
                                class="cursor-pointer rounded-2xl border p-4 flex items-start gap-3 transition"
                                :class="channel === 'telepon' ? 'border-[#0b234d] bg-amber-50/60 ring-1 ring-[#0b234d]' : 'border-slate-200 hover:bg-slate-50'"
                            >
                                <input
                                    type="radio"
                                    name="channel"
                                    value="telepon"
                                    x-model="channel"
                                    class="mt-1 text-[#0b234d] focus:ring-[#0b234d]"
                                />
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Permintaan Telepon</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Sertakan nomor Anda agar petugas segera menelepon balik.</div>
                                </div>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('channel')" class="mt-2" />
                    </div>

                    <div x-show="channel === 'telepon'" x-cloak>
                        <x-input-label for="phone" value="Nomor Telepon / WhatsApp Anda" />
                        <x-text-input
                            id="phone"
                            name="phone"
                            type="text"
                            class="mt-1.5 block w-full"
                            :value="old('phone')"
                            placeholder="Contoh: 081234567890"
                        />
                        <p class="mt-1 text-xs text-slate-500">Petugas akan menerima tombol panggil langsung ke nomor ini di notifikasinya.</p>
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="report_id" value="Tautkan ke Tiket Laporan (Opsional)" />
                        <select
                            id="report_id"
                            name="report_id"
                            class="mt-1.5 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
                        >
                            <option value="">-- Tanpa Tiket Tertentu --</option>
                            @foreach ($myReports as $item)
                                <option value="{{ $item->id }}" @selected((string) old('report_id', $selectedReportId) === (string) $item->id)>
                                    #{{ $item->id }} — {{ \Illuminate\Support\Str::limit($item->title, 45) }} ({{ $item->location->room }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('report_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="subject" value="Subjek / Keperluan" />
                        <x-text-input
                            id="subject"
                            name="subject"
                            type="text"
                            class="mt-1.5 block w-full"
                            :value="old('subject')"
                            placeholder="Contoh: Mohon pengecekan segera ruang praktikum"
                            required
                        />
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="message" value="Pesan untuk Petugas" />
                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            class="mt-1.5 block w-full border-slate-300 focus:border-[#0b234d] focus:ring-[#0b234d] rounded-xl shadow-sm text-sm"
                            placeholder="Tuliskan detail kondisi darurat atau pertanyaan Anda (minimal 10 karakter)..."
                            required
                        >{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-full font-semibold text-xs text-slate-700 uppercase tracking-widest hover:bg-slate-50 transition">
                            Kembali
                        </a>
                        <x-primary-button class="rounded-full px-5 py-2.5">
                            Kirim ke Petugas
                        </x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Kartu Info Kontak Siaga Kampus --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="relative overflow-hidden rounded-2xl bg-[#0b234d] text-white p-6 shadow-md">
                    <img
                        src="{{ asset('images/kampus-rektorat.jpg') }}"
                        alt="Kampus UNIB"
                        class="absolute inset-0 w-full h-full object-cover opacity-30"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#071836] via-[#0b234d]/85 to-[#0b234d]/75"></div>

                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-white p-1.5 rounded-xl">
                                <x-application-logo class="w-9 h-9" />
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-amber-300">Layanan Siaga</div>
                                <h3 class="text-lg font-bold">Petugas Sarpras Fakultas</h3>
                            </div>
                        </div>

                        <p class="text-xs text-blue-100/90 leading-relaxed">
                            Setiap pesan chat maupun permintaan telepon dari halaman ini langsung tercatat ke lonceng notifikasi seluruh petugas yang sedang bertugas.
                        </p>

                        <div class="rounded-xl bg-white/10 border border-white/15 p-4 space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-blue-200">Jam Operasional</span>
                                <span class="font-semibold">{{ config('sipefa.petugas_service_hours') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-blue-200">Telepon Siaga</span>
                                <span class="font-bold text-amber-300">{{ config('sipefa.petugas_phone_display') }}</span>
                            </div>
                        </div>

                        <a
                            href="tel:{{ config('sipefa.petugas_phone_tel') }}"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-amber-400 text-slate-950 text-xs font-bold uppercase tracking-wider hover:bg-amber-300 transition"
                        >
                            Hubungi Telepon Langsung
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
