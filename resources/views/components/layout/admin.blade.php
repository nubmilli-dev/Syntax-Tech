@props(['title' => 'Admin Dashboard | Syntax Technology'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>{{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback for local preview -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: {
                                600: '#334155',
                                900: '#0f172a'
                            },
                            secondary: {
                                500: '#f59e0b',
                                600: '#d97706'
                            },
                            accent: {
                                500: '#06b6d4'
                            },
                            surface: '#ffffff',
                            background: '#f8fafc',
                            success: '#10b981',
                            warning: '#f59e0b',
                            error: '#ef4444'
                        },
                        fontFamily: {
                            heading: ['"Plus Jakarta Sans"', 'sans-serif'],
                            body: ['Inter', 'sans-serif']
                        }
                    }
                }
            }
        </script>
    @endif
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-background text-primary-900 font-body flex" x-data="{ mobileMenuOpen: false }">
    
    <!-- Mobile sidebar --> 
    <div x-show="mobileMenuOpen" class="fixed inset-0 z-40 flex md:hidden" role="dialog" aria-modal="true"> 
        <!-- Overlay --> 
        <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-600 bg-opacity-75" @click="mobileMenuOpen = false"></div> 
        
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative flex w-full max-w-xs flex-1 flex-col bg-primary-900 text-white pt-5 pb-4"> 
            <div class="absolute top-0 right-0 -mr-12 pt-2"> 
                <button type="button" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" @click="mobileMenuOpen = false"> 
                    <span class="sr-only">Close sidebar</span> 
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"> 
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /> 
                    </svg> 
                </button> 
            </div> 
            <div class="flex flex-shrink-0 items-center px-4 mb-4"> 
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-heading font-bold text-white tracking-tight flex items-center"> 
                    SYNTAX <span class="text-accent-500 ml-1">ADMIN</span> 
                </a> 
            </div> 
            <div class="h-0 flex-1 overflow-y-auto"> 
                <nav class="space-y-1 px-2"> 
                    <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">Dashboard</x-admin.nav-link> 
                    <div class="pt-4 pb-2"><p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Leads</p></div> 
                    <x-admin.nav-link href="{{ route('admin.leads.printing.index') }}" :active="request()->routeIs('admin.leads.printing.*')">Printing</x-admin.nav-link> 
                    <x-admin.nav-link href="{{ route('admin.leads.training.index') }}" :active="request()->routeIs('admin.leads.training.*')">Training</x-admin.nav-link> 
                    <x-admin.nav-link href="{{ route('admin.leads.software.index') }}" :active="request()->routeIs('admin.leads.software.*')">Software</x-admin.nav-link> 
                    <x-admin.nav-link href="{{ route('admin.leads.general.index') }}" :active="request()->routeIs('admin.leads.general.*')">General</x-admin.nav-link> 
                    <div class="pt-4 pb-2"><p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Content</p></div> 
                    <x-admin.nav-link href="{{ route('admin.content.portfolio.index') }}" :active="request()->routeIs('admin.content.portfolio.*')">Portfolio</x-admin.nav-link> 
                    <x-admin.nav-link href="{{ route('admin.content.testimonials.index') }}" :active="request()->routeIs('admin.content.testimonials.*')">Testimonials</x-admin.nav-link> 
                    <x-admin.nav-link href="{{ route('admin.content.insights.index') }}" :active="request()->routeIs('admin.content.insights.*')">Insights</x-admin.nav-link> 
                </nav> 
            </div> 
        </div> 
        <div class="w-14 flex-shrink-0" aria-hidden="true"></div> 
    </div> 

    <!-- Sidebar -->
    <div class="w-64 bg-primary-900 text-white hidden md:flex flex-col flex-shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-primary-600/30">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-heading font-bold text-white tracking-tight flex items-center">
                SYNTAX <span class="text-accent-500 ml-1">ADMIN</span>
            </a>
        </div>
        
        <div class="flex-1 overflow-y-auto py-4">
            <nav class="space-y-1 px-3">
                <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </x-admin.nav-link>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Leads & Inquiries</p>
                </div>
                
                <x-admin.nav-link href="{{ route('admin.leads.printing.index') }}" :active="request()->routeIs('admin.leads.printing.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Printing Requests
                </x-admin.nav-link>

                <x-admin.nav-link href="{{ route('admin.leads.training.index') }}" :active="request()->routeIs('admin.leads.training.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Training Regs
                </x-admin.nav-link>

                <x-admin.nav-link href="{{ route('admin.leads.software.index') }}" :active="request()->routeIs('admin.leads.software.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                    Software Consultations
                </x-admin.nav-link>

                <x-admin.nav-link href="{{ route('admin.leads.general.index') }}" :active="request()->routeIs('admin.leads.general.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    General Inquiries
                </x-admin.nav-link>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Content Management</p>
                </div>

                <x-admin.nav-link href="{{ route('admin.content.portfolio.index') }}" :active="request()->routeIs('admin.content.portfolio.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Portfolio
                </x-admin.nav-link>

                <x-admin.nav-link href="{{ route('admin.content.testimonials.index') }}" :active="request()->routeIs('admin.content.testimonials.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Testimonials
                </x-admin.nav-link>

                <x-admin.nav-link href="{{ route('admin.content.insights.index') }}" :active="request()->routeIs('admin.content.insights.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15" />
                    </svg>
                    Insights (Blog)
                </x-admin.nav-link>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">System</p>
                </div>

                <x-admin.nav-link href="{{ route('admin.system.settings.index') }}" :active="request()->routeIs('admin.system.settings.*')">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Website Settings
                </x-admin.nav-link>

            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Topbar -->
        <header class="bg-surface shadow-sm border-b border-slate-200 z-10 flex-shrink-0 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center md:hidden"> 
                <button type="button" @click="mobileMenuOpen = true" class="-ml-2 mr-2 inline-flex h-12 w-12 items-center justify-center rounded-md text-slate-500 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"> 
                    <span class="sr-only">Open sidebar</span> 
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"> 
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /> 
                    </svg> 
                </button> 
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-heading font-bold text-primary-900 tracking-tight">
                    SYNTAX <span class="text-accent-500">ADMIN</span>
                </a>
            </div>
            
            <div class="flex-1 flex justify-end items-center">
                <div class="relative ml-3">
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-slate-700 hidden sm:block">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-primary-600 hover:text-error transition-colors">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 relative overflow-y-auto focus:outline-none">
            {{ $slot }}
        </main>
    </div>

</body>
</html>
