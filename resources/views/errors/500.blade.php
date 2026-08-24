<x-layout.app title="Server Error | Syntax Technology">
    <div class="flex-grow flex items-center justify-center py-24 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full text-center">
            <h1 class="text-9xl font-heading font-extrabold text-slate-200">500</h1>
            <h2 class="mt-4 text-3xl font-heading font-bold text-primary-900 tracking-tight">Internal Server Error</h2>
            <p class="mt-4 text-lg text-primary-600 mb-8 leading-relaxed">
                Something went wrong on our end. We're looking into it. Please try again later.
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
