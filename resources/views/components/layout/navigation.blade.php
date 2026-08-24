@props(['isMobile' => false])

@php
    $links = [
        ['label' => 'Printing', 'url' => '/services/printing'],
        ['label' => 'Training', 'url' => '/services/training'],
        ['label' => 'Software', 'url' => '/services/software'],
        ['label' => 'Portfolio', 'url' => '/portfolio'],
        ['label' => 'About', 'url' => '/about'],
    ];

    $desktopClass = "text-base font-medium text-primary-600 hover:text-primary-900 transition-colors focus:outline-none focus:ring-2 focus:ring-accent-500 rounded-sm px-2 py-1";
    $mobileClass = "block px-3 py-3 rounded-md text-base font-medium text-primary-900 hover:text-primary-900 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-accent-500 transition-colors";
@endphp

@foreach($links as $link)
    <a href="{{ $link['url'] }}" 
       class="{{ request()->is(ltrim($link['url'], '/').'*') ? ($isMobile ? 'bg-slate-50 text-secondary-600 font-semibold' : 'text-secondary-600 font-semibold') : '' }} {{ $isMobile ? $mobileClass : $desktopClass }}">
        {{ $link['label'] }}
    </a>
@endforeach
