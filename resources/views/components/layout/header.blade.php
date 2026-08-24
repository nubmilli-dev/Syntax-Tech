<header class="bg-surface border-b border-slate-200 sticky top-0 z-40 w-full" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-accent-500 rounded-sm">
                    <!-- Temporary Logo Placeholder -->
                    <div class="w-10 h-10 bg-primary-900 rounded-lg flex items-center justify-center">
                        <span class="text-white font-heading font-bold text-xl">S</span>
                    </div>
                    <span class="font-heading font-bold text-xl tracking-tight text-primary-900">Syntax</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8 items-center" aria-label="Desktop Navigation">
                <x-layout.navigation />
                <x-ui.button variant="primary" href="/start">
                    Start a Project
                </x-ui.button>
            </nav>

            <!-- Mobile menu button -->
            <div class="flex items-center md:hidden">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen.toString()" class="inline-flex items-center justify-center p-2 rounded-md text-primary-600 hover:text-primary-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-accent-500">
                    <span class="sr-only">Open main menu</span>
                    <!-- Icon when menu is closed -->
                    <svg x-show="!mobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Icon when menu is open -->
                    <svg x-show="mobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu panel -->
    <nav x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="md:hidden absolute top-20 inset-x-0 bg-surface border-b border-slate-200 shadow-lg"
         id="mobile-menu"
         aria-label="Mobile Navigation"
         style="display: none;">
        <div class="px-4 pt-2 pb-6 space-y-1 sm:px-6">
            <x-layout.navigation isMobile="true" />
            
            <div class="pt-4 mt-4 border-t border-slate-200">
                <a href="/start" class="block w-full text-center px-4 py-3 rounded-md text-base font-semibold bg-secondary-500 text-white hover:bg-secondary-600 focus:outline-none focus:ring-2 focus:ring-accent-500">
                    Start a Project
                </a>
            </div>
        </div>
    </nav>
</header>
