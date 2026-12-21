@props(['status'])

@php
    $classes = match ($status) {
        'baru' => 'bg-sky-100 text-sky-800',
        'diverifikasi' => 'bg-indigo-100 text-indigo-800',
        'diproses' => 'bg-amber-100 text-amber-800',
        'selesai' => 'bg-emerald-100 text-emerald-800',
        'ditolak' => 'bg-rose-100 text-rose-800',
        default => 'bg-gray-100 text-gray-800',
    };
    $label = \App\Models\Report::STATUS_LABELS[$status] ?? ucfirst((string) $status);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {$classes}"]) }}>
    {{ $label }}
</span>
