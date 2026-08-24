<x-layout.app title="Page Not Found | Syntax Technology">
    <div class="flex-grow flex items-center justify-center py-24 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full text-center">
            <h1 class="text-9xl font-heading font-extrabold text-slate-200">404</h1>
            <h2 class="mt-4 text-3xl font-heading font-bold text-primary-900 tracking-tight">Page Not Found</h2>
            <p class="mt-4 text-lg text-primary-600 mb-8 leading-relaxed">
                The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <x-ui.button variant="primary" href="/">
                    Go to Homepage
                </x-ui.button>
                <x-ui.button variant="outline" href="/start">
                    Contact Support
                </x-ui.button>
            </div>
        </div>
    </div>
</x-layout.app>
