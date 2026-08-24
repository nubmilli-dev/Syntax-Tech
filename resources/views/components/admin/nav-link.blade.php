@props(['active'])

@php
$classes = ($active ?? false)
            ? 'bg-primary-800 text-white group flex items-center px-3 py-2 text-sm font-medium rounded-md'
            : 'text-slate-300 hover:bg-primary-800 hover:text-white group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
