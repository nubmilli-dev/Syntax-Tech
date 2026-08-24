<x-layout.app title="Request Submitted | Syntax Technology">
    <div class="flex-grow flex items-center justify-center py-24 px-4 sm:px-6 lg:px-8 bg-background">
        <div class="max-w-md w-full text-center">
            <div class="w-16 h-16 bg-success/10 text-success rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl font-heading font-bold text-primary-900 mb-4">Request Submitted</h1>
            <p class="text-lg text-primary-600 mb-6">Thank you. Your request has been successfully received by our team.</p>
            
            <div class="bg-surface border border-slate-200 rounded-lg p-6 mb-8">
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-2">Your Reference Number</p>
                <p class="text-3xl font-heading font-extrabold text-primary-900 tracking-widest">{{ $reference }}</p>
            </div>

            <p class="text-sm text-primary-600 mb-8 leading-relaxed">
                Please save this reference number. Our team will review your specifications and contact you shortly with a quotation or if we need further clarification.
            </p>

            <x-ui.button variant="primary" href="/">
                Return to Homepage
            </x-ui.button>
        </div>
    </div>
</x-layout.app>
