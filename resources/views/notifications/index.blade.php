<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Pusat Notifikasi Petugas
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    {{ $unreadCount }} notifikasi belum dibaca dari laporan baru, chat, maupun permintaan telepon.
                </p>
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-[#0b234d] text-white text-xs font-bold uppercase tracking-widest rounded-full hover:bg-[#153e85] transition">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Filter Jenis Notifikasi --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 p-4 flex flex-wrap items-center gap-2 shadow-sm">
                <a href="{{ route('notifications.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $filterKind === '' && ! $onlyUnread ? 'bg-[#0b234d] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('notifications.index', ['unread' => 1]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $onlyUnread ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                    Belum Dibaca ({{ $unreadCount }})
                </a>
                <a href="{{ route('notifications.index', ['kind' => 'laporan_baru']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $filterKind === 'laporan_baru' ? 'bg-sky-600 text-white' : 'bg-sky-50 text-sky-800 hover:bg-sky-100' }}">
                    Laporan Baru
                </a>
                <a href="{{ route('notifications.index', ['kind' => 'chat']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $filterKind === 'chat' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                    Chat Masuk
                </a>
                <a href="{{ route('notifications.index', ['kind' => 'telepon']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $filterKind === 'telepon' ? 'bg-amber-400 text-slate-950' : 'bg-amber-50 text-amber-900 hover:bg-amber-100' }}">
                    Permintaan Telepon
                </a>
            </div>

            {{-- Daftar Notifikasi --}}
            <div class="space-y-3">
                @forelse ($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $kind = $data['kind'] ?? 'info';
                        $isUnread = $notification->read_at === null;
                        $badgeClass = match ($kind) {
                            'laporan_baru' => 'bg-sky-100 text-sky-800 border-sky-200',
                            'chat' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'telepon' => 'bg-amber-100 text-amber-900 border-amber-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                        $badgeLabel = match ($kind) {
                            'laporan_baru' => 'Laporan Baru',
                            'chat' => 'Chat Masuk',
                            'telepon' => 'Permintaan Telepon',
                            default => 'Info',
                        };
                    @endphp

                    <div class="rounded-2xl border {{ $isUnread ? 'bg-white border-[#0b234d]/30 ring-1 ring-[#0b234d]/10 shadow-sm' : 'bg-white/80 border-slate-200/80' }} p-5 transition">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                            <div class="space-y-2 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                    @if ($isUnread)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white uppercase">
                                            Baru
                                        </span>
                                    @endif
                                    <span class="text-xs text-slate-400">
                                        {{ $notification->created_at?->format('d M Y, H:i') }} ({{ $notification->created_at?->diffForHumans() }})
                                    </span>
                                </div>

                                <h3 class="text-base font-bold text-slate-900">
                                    {{ $data['title'] ?? 'Notifikasi' }}
                                </h3>
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    {{ $data['message'] ?? '' }}
                                </p>

                                <div class="pt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                    @if (! empty($data['sender_name']))
                                        <span>Pengirim: <strong class="text-slate-800">{{ $data['sender_name'] }}</strong> ({{ $data['sender_email'] ?? '-' }})</span>
                                    @endif

                                    @if (! empty($data['phone']))
                                        <span>
                                            Nomor Telepon:
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $data['phone']) }}" class="font-bold text-[#0b234d] underline hover:text-amber-600">
                                                {{ $data['phone'] }}
                                            </a>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap sm:flex-col items-end gap-2 shrink-0">
                                @if (! empty($data['action_url']))
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="redirect_to_target" value="1" />
                                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-full bg-[#0b234d] text-white text-xs font-bold hover:bg-[#153e85] transition">
                                            Buka Tiket &rarr;
                                        </button>
                                    </form>
                                @endif

                                @if (! empty($data['phone']))
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $data['phone']) }}" class="inline-flex items-center px-4 py-2 rounded-full bg-amber-400 text-slate-950 text-xs font-bold hover:bg-amber-300 transition">
                                        Telepon Balik
                                    </a>
                                @endif

                                @if ($isUnread)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-10 text-center text-slate-500">
                        <div class="font-semibold text-slate-700">Tidak ada notifikasi</div>
                        <div class="text-xs text-slate-400 mt-1">Notifikasi laporan baru, chat, dan permintaan telepon akan muncul di sini.</div>
                    </div>
                @endforelse
            </div>

            @if ($notifications->hasPages())
                <div class="bg-white rounded-2xl border border-slate-200/90 px-6 py-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
