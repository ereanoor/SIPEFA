@use('App\Models\Report')

<x-app-layout>
    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Header Dashboard bergaya Modern SaaS --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Dashboard
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        @if (Auth::user()->isPetugas())
                            Pantau, verifikasi, dan selesaikan laporan fasilitas Universitas Bengkulu secara terstruktur.
                        @else
                            Pantau status laporan kerusakan fasilitas Anda dan riwayat tindak lanjutnya dengan mudah.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @can('create', Report::class)
                        <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#0b234d] text-white text-xs font-bold uppercase tracking-wider rounded-full shadow-sm hover:bg-[#153e85] transition">
                            <span>+</span> Buat Laporan
                        </a>
                    @endcan
                    @can('viewAny', \App\Models\Location::class)
                        <a href="{{ route('locations.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#0b234d] text-white text-xs font-bold uppercase tracking-wider rounded-full shadow-sm hover:bg-[#153e85] transition">
                            <span>+</span> Tambah Lokasi
                        </a>
                    @endcan
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white text-slate-700 border border-slate-300 text-xs font-semibold uppercase tracking-wider rounded-full hover:bg-slate-50 transition">
                        {{ Auth::user()->isPetugas() ? 'Semua Laporan' : 'Laporan Saya' }}
                    </a>
                </div>
            </div>

            {{-- Baris 1: 4 Kartu KPI Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- Kartu 1: Total Laporan (Gradient Biru Navy UNIB) --}}
                <a href="{{ route('reports.index') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b234d] via-[#123775] to-[#1d50a3] text-white p-5 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-blue-100">Total Laporan</span>
                        <span class="w-8 h-8 rounded-full bg-white text-[#0b234d] flex items-center justify-center group-hover:scale-105 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 text-4xl font-extrabold tracking-tight">{{ $totalReports }}</div>
                    <div class="mt-3 inline-flex items-center gap-1.5 text-xs text-amber-300 font-medium">
                        <span class="px-1.5 py-0.5 rounded bg-white/15 text-white font-semibold">{{ $activeReportsCount }}</span>
                        <span>Tiket aktif sedang ditangani</span>
                    </div>
                </a>

                {{-- Kartu 2: Menunggu Verifikasi --}}
                <a href="{{ route('reports.index', ['status' => Report::STATUS_BARU]) }}" class="group rounded-2xl bg-white border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-700">Menunggu Verifikasi</span>
                        <span class="w-8 h-8 rounded-full border border-slate-200 text-slate-600 flex items-center justify-center group-hover:border-[#0b234d] group-hover:text-[#0b234d] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $statusCounts[Report::STATUS_BARU] }}</div>
                    <div class="mt-3 inline-flex items-center gap-1.5 text-xs text-sky-700 font-medium">
                        <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                        Diverifikasi: {{ $statusCounts[Report::STATUS_DIVERIFIKASI] }} tiket
                    </div>
                </a>

                {{-- Kartu 3: Sedang Diproses --}}
                <a href="{{ route('reports.index', ['status' => Report::STATUS_DIPROSES]) }}" class="group rounded-2xl bg-white border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-700">Sedang Diproses</span>
                        <span class="w-8 h-8 rounded-full border border-slate-200 text-slate-600 flex items-center justify-center group-hover:border-[#0b234d] group-hover:text-[#0b234d] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $statusCounts[Report::STATUS_DIPROSES] }}</div>
                    <div class="mt-3 inline-flex items-center gap-1.5 text-xs text-amber-700 font-medium">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Dalam perbaikan teknisi
                    </div>
                </a>

                {{-- Kartu 4: Laporan Selesai --}}
                <a href="{{ route('reports.index', ['status' => Report::STATUS_SELESAI]) }}" class="group rounded-2xl bg-white border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-700">Laporan Selesai</span>
                        <span class="w-8 h-8 rounded-full border border-slate-200 text-slate-600 flex items-center justify-center group-hover:border-[#0b234d] group-hover:text-[#0b234d] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $statusCounts[Report::STATUS_SELESAI] }}</div>
                    <div class="mt-3 inline-flex items-center gap-1.5 text-xs text-emerald-700 font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Ditolak / duplikat: {{ $statusCounts[Report::STATUS_DITOLAK] }}
                    </div>
                </a>
            </div>

            {{-- Baris 2: Analitik 7 Hari + Prioritas & Pengingat + Kategori Terbanyak --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- Analitik 7 Hari (Gaya Kapsul Donezo) --}}
                <div class="lg:col-span-5 rounded-2xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Tren Laporan (7 Hari)</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Jumlah laporan masuk per hari</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0b234d]">
                            Mingguan
                        </span>
                    </div>

                    <div class="mt-6 h-44 flex items-end justify-between gap-2.5 pt-6">
                        @foreach ($dailyTrend as $index => $day)
                            @php
                                $isPeak = $day['count'] > 0 && $day['percent'] >= 80;
                            @endphp
                            <div class="flex-1 flex flex-col items-center h-full justify-end group" title="{{ $day['full_date'] }}: {{ $day['count'] }} laporan">
                                <span class="mb-1.5 text-[11px] font-bold {{ $day['count'] > 0 ? 'text-[#0b234d]' : 'text-slate-400' }}">
                                    {{ $day['count'] }}
                                </span>
                                @if ($day['count'] > 0)
                                    <div
                                        style="height: {{ $day['percent'] }}%"
                                        class="w-full max-w-[38px] rounded-full transition-all duration-300 {{ $isPeak ? 'bg-[#0b234d]' : 'bg-gradient-to-t from-[#1a4898] to-[#5b8ae0]' }}"
                                    ></div>
                                @else
                                    <div
                                        style="height: {{ $day['percent'] }}%"
                                        class="w-full max-w-[38px] rounded-full bg-striped-bar border border-slate-200/80"
                                    ></div>
                                @endif
                                <span class="mt-2 text-xs font-medium text-slate-500">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Sorotan Prioritas & Tindakan Cepat --}}
                <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-bold text-slate-900">Prioritas &amp; Perhatian</h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                Tinggi: {{ $highPriorityActive }}
                            </span>
                        </div>
                        <div class="mt-4">
                            <div class="text-lg font-bold text-[#0b234d] leading-snug">
                                @if ($highPriorityActive > 0)
                                    {{ $highPriorityActive }} Tiket Aktif Berprioritas Tinggi
                                @else
                                    Tidak Ada Antrean Prioritas Tinggi
                                @endif
                            </div>
                            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                                @if (Auth::user()->isPetugas())
                                    Segera verifikasi tiket berstatus <strong>Menunggu Verifikasi</strong> dan tinjau laporan duplikat ({{ $mergedDuplicatesCount }} tiket telah digabung).
                                @else
                                    Gunakan deteksi laporan ganda otomatis sebelum mengirim tiket baru untuk menghindari laporan berulang.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        @if (Auth::user()->isPetugas())
                            <a href="{{ route('reports.index', ['priority' => Report::PRIORITY_TINGGI]) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#0b234d] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#153e85] transition">
                                Tinjau Prioritas Tinggi
                            </a>
                        @else
                            <a href="{{ route('reports.create') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#0b234d] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#153e85] transition">
                                + Laporkan Fasilitas Rusak
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Distribusi Kategori Kerusakan --}}
                <div class="lg:col-span-3 rounded-2xl bg-white border border-slate-200/90 p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900">Kategori</h2>
                        <a href="{{ route('reports.index') }}" class="px-2.5 py-1 rounded-full border border-slate-200 text-[11px] font-semibold text-slate-600 hover:border-[#0b234d] hover:text-[#0b234d] transition">
                            Semua
                        </a>
                    </div>

                    @php
                        $dotColors = ['bg-[#0b234d]', 'bg-amber-500', 'bg-sky-500', 'bg-emerald-500', 'bg-rose-500'];
                    @endphp

                    <ul class="mt-4 space-y-3">
                        @forelse ($categoryBreakdown as $idx => $cat)
                            <li class="flex items-center justify-between text-sm">
                                <a href="{{ route('reports.index', ['category' => $cat['key']]) }}" class="flex items-center gap-2.5 text-slate-700 hover:text-[#0b234d] font-medium">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $dotColors[$idx % count($dotColors)] }}"></span>
                                    <span>{{ $cat['label'] }}</span>
                                </a>
                                <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700">
                                    {{ $cat['total'] }}
                                </span>
                            </li>
                        @empty
                            <li class="text-xs text-slate-400">Belum ada data kategori.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Baris 3: Antrean Laporan Terbaru + Progress Half-Donut + Visual Kampus UNIB --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- Antrean & Laporan Terbaru --}}
                <div class="lg:col-span-5 rounded-2xl bg-white border border-slate-200/90 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">
                            {{ Auth::user()->isPetugas() ? 'Antrean Laporan Terbaru' : 'Laporan Terbaru Anda' }}
                        </h2>
                        <a href="{{ route('reports.index') }}" class="px-3 py-1 rounded-full border border-slate-200 text-xs font-semibold text-slate-600 hover:border-[#0b234d] hover:text-[#0b234d] transition">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="space-y-3.5">
                        @forelse ($recentReports as $report)
                            <a href="{{ route('reports.show', $report) }}" class="flex items-center justify-between gap-3 p-2.5 -mx-2.5 rounded-xl hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-blue-50 text-[#0b234d] border border-blue-100 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(mb_substr($report->user->name, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-slate-900 truncate">
                                            {{ $report->title }}
                                        </div>
                                        <div class="text-xs text-slate-500 truncate">
                                            {{ $report->location->room }} &bull; {{ $report->user->name }}
                                        </div>
                                    </div>
                                </div>
                                <x-status-badge :status="$report->status" class="shrink-0" />
                            </a>
                        @empty
                            <p class="text-sm text-slate-500 py-4 text-center">Belum ada laporan tercatat.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Tingkat Penyelesaian (Half-Donut SVG Gauge) --}}
                @php
                    $arcLength = 251.2;
                    $doneDash = round(($completionRate / 100) * $arcLength, 1);
                @endphp
                <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200/90 p-6 shadow-sm flex flex-col justify-between">
                    <h2 class="text-base font-bold text-slate-900">Progres Penyelesaian</h2>

                    <div class="relative flex flex-col items-center justify-center my-2">
                        <svg viewBox="0 0 200 115" class="w-56 h-32">
                            <defs>
                                <pattern id="sipefaHatch" width="6" height="6" patternTransform="rotate(45 0 0)" patternUnits="userSpaceOnUse">
                                    <line x1="0" y1="0" x2="0" y2="6" stroke="#cbd5e1" stroke-width="2.5" />
                                </pattern>
                            </defs>
                            {{-- Latar belakang setengah lingkaran berarsir --}}
                            <path
                                d="M 20 100 A 80 80 0 0 1 180 100"
                                fill="none"
                                stroke="url(#sipefaHatch)"
                                stroke-width="20"
                                stroke-linecap="round"
                            />
                            {{-- Progres selesai (Biru Navy UNIB) --}}
                            @if ($completionRate > 0)
                                <path
                                    d="M 20 100 A 80 80 0 0 1 180 100"
                                    fill="none"
                                    stroke="#0b234d"
                                    stroke-width="20"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ $doneDash }} {{ $arcLength }}"
                                />
                            @endif
                        </svg>
                        <div class="-mt-12 text-center">
                            <div class="text-3xl font-extrabold text-slate-900">{{ $completionRate }}%</div>
                            <div class="text-xs font-medium text-slate-500">Tiket Selesai</div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-center gap-4 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#0b234d]"></span>
                            Selesai ({{ $statusCounts[Report::STATUS_SELESAI] }})
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            Aktif ({{ $activeReportsCount }})
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                            Ditolak ({{ $statusCounts[Report::STATUS_DITOLAK] }})
                        </span>
                    </div>
                </div>

                {{-- Kartu Visual Kampus UNIB & Statistik Lokasi --}}
                <div class="lg:col-span-3 relative overflow-hidden rounded-2xl bg-[#0b234d] text-white p-6 shadow-md flex flex-col justify-between">
                    <img
                        src="{{ asset('images/kampus-rektorat.jpg') }}"
                        alt="Gedung Rektorat Universitas Bengkulu"
                        class="absolute inset-0 w-full h-full object-cover opacity-35"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#071836] via-[#0b234d]/85 to-[#0b234d]/70"></div>

                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Fasilitas UNIB</span>
                        <div class="bg-white p-1 rounded-lg">
                            <x-application-logo class="w-6 h-6" />
                        </div>
                    </div>

                    <div class="relative z-10 my-4">
                        <div class="text-3xl font-extrabold tracking-tight">{{ $totalLocations }} Lokasi</div>
                        <p class="mt-1 text-xs text-blue-100/90">
                            Ruang kuliah, laboratorium, &amp; area fakultas terdaftar di sistem.
                        </p>
                    </div>

                    <div class="relative z-10">
                        @can('viewAny', \App\Models\Location::class)
                            <a href="{{ route('locations.index') }}" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-full bg-amber-400 text-slate-950 text-xs font-bold uppercase tracking-wider hover:bg-amber-300 transition">
                                Kelola Data Lokasi
                            </a>
                        @else
                            <a href="{{ route('reports.index') }}" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-full bg-amber-400 text-slate-950 text-xs font-bold uppercase tracking-wider hover:bg-amber-300 transition">
                                Pantau Tiket Saya
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
