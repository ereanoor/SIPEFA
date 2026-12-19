@props(['priority'])

@php
    $classes = match ($priority) {
        'tinggi' => 'bg-rose-100 text-rose-800',
        'sedang' => 'bg-amber-100 text-amber-800',
        'rendah' => 'bg-slate-100 text-slate-700',
        default => 'bg-gray-100 text-gray-800',
    };
    $label = \App\Models\Report::PRIORITY_LABELS[$priority] ?? ucfirst((string) $priority);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {$classes}"]) }}>
    {{ $label }}
</span>
