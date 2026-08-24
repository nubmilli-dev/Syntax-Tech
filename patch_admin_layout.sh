#!/bin/bash
sed -i 's/<body class="min-h-screen bg-background text-primary-900 font-body flex">/<body class="min-h-screen bg-background text-primary-900 font-body flex" x-data="{ mobileMenuOpen: false }">/g' resources/views/components/layout/admin.blade.php

# Inject Mobile Menu
sed -i '/<!-- Sidebar -->/i \
    <!-- Mobile sidebar --> \
    <div x-show="mobileMenuOpen" class="fixed inset-0 z-40 flex md:hidden" role="dialog" aria-modal="true"> \
        <!-- Overlay --> \
        <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-600 bg-opacity-75" @click="mobileMenuOpen = false"></div> \
        \
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative flex w-full max-w-xs flex-1 flex-col bg-primary-900 text-white pt-5 pb-4"> \
            <div class="absolute top-0 right-0 -mr-12 pt-2"> \
                <button type="button" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" @click="mobileMenuOpen = false"> \
                    <span class="sr-only">Close sidebar</span> \
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"> \
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /> \
                    </svg> \
                </button> \
            </div> \
            <div class="flex flex-shrink-0 items-center px-4 mb-4"> \
                <a href="{{ route('\''admin.dashboard'\'') }}" class="text-xl font-heading font-bold text-white tracking-tight flex items-center"> \
                    SYNTAX <span class="text-accent-500 ml-1">ADMIN</span> \
                </a> \
            </div> \
            <div class="h-0 flex-1 overflow-y-auto"> \
                <nav class="space-y-1 px-2"> \
                    <x-admin.nav-link href="{{ route('\''admin.dashboard'\'') }}" :active="request()->routeIs('\''admin.dashboard'\'')">Dashboard</x-admin.nav-link> \
                    <div class="pt-4 pb-2"><p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Leads</p></div> \
                    <x-admin.nav-link href="{{ route('\''admin.leads.printing.index'\'') }}" :active="request()->routeIs('\''admin.leads.printing.*'\'')">Printing</x-admin.nav-link> \
                    <x-admin.nav-link href="{{ route('\''admin.leads.training.index'\'') }}" :active="request()->routeIs('\''admin.leads.training.*'\'')">Training</x-admin.nav-link> \
                    <x-admin.nav-link href="{{ route('\''admin.leads.software.index'\'') }}" :active="request()->routeIs('\''admin.leads.software.*'\'')">Software</x-admin.nav-link> \
                    <x-admin.nav-link href="{{ route('\''admin.leads.general.index'\'') }}" :active="request()->routeIs('\''admin.leads.general.*'\'')">General</x-admin.nav-link> \
                    <div class="pt-4 pb-2"><p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Content</p></div> \
                    <x-admin.nav-link href="{{ route('\''admin.content.portfolio.index'\'') }}" :active="request()->routeIs('\''admin.content.portfolio.*'\'')">Portfolio</x-admin.nav-link> \
                    <x-admin.nav-link href="{{ route('\''admin.content.testimonials.index'\'') }}" :active="request()->routeIs('\''admin.content.testimonials.*'\'')">Testimonials</x-admin.nav-link> \
                    <x-admin.nav-link href="{{ route('\''admin.content.insights.index'\'') }}" :active="request()->routeIs('\''admin.content.insights.*'\'')">Insights</x-admin.nav-link> \
                </nav> \
            </div> \
        </div> \
        <div class="w-14 flex-shrink-0" aria-hidden="true"></div> \
    </div> \
' resources/views/components/layout/admin.blade.php

