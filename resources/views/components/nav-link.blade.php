@props(['active'])

@php
$classes = ($active ?? false)
            ? 'group flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#0b234d] shadow-sm transition duration-150 ease-in-out'
            : 'group flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-[#0b234d] hover:bg-slate-100 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
