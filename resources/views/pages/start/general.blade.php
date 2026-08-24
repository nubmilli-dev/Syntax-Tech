<x-layout.app title="General Inquiry | Syntax Technology">
    <div class="bg-surface border-b border-slate-200 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-heading font-bold text-primary-900">General Inquiry</h1>
            <p class="mt-4 text-primary-600">Not sure what you need? Send us a message and our team will get back to you with the right guidance.</p>
        </div>
    </div>

    <div class="py-12 bg-background">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.card class="p-8 border-t-4 border-t-slate-400">
                
                @if ($errors->any())
                    <div class="mb-8 p-4 bg-error/10 border border-error/20 rounded-md text-error text-sm">
                        <p class="font-bold mb-2">Please correct the following errors:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('start.general.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-1 md:col-span-2">
                            <label for="contact_name" class="block text-sm font-medium text-primary-900 mb-1">Your Name / Organization <span class="text-error">*</span></label>
                            <x-ui.input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required />
                        </div>
                        
                        <div class="col-span-1">
                            <label for="contact_email" class="block text-sm font-medium text-primary-900 mb-1">Email Address <span class="text-error">*</span></label>
                            <x-ui.input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" required />
                        </div>
                        
                        <div class="col-span-1">
                            <label for="contact_phone" class="block text-sm font-medium text-primary-900 mb-1">Phone Number</label>
                            <x-ui.input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="subject" class="block text-sm font-medium text-primary-900 mb-1">Subject</label>
                            <x-ui.input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="What is this regarding?" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="message" class="block text-sm font-medium text-primary-900 mb-1">Message <span class="text-error">*</span></label>
                            <p class="text-xs text-primary-600 mb-2">Please provide as much detail as possible so we can route your inquiry to the right specialist.</p>
                            <textarea id="message" name="message" rows="5" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required>{{ old('message') }}</textarea>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200">
                        <x-ui.button variant="primary" type="submit" class="w-full justify-center bg-slate-800 hover:bg-slate-900 focus:ring-slate-900 text-white py-3">
                            Send Inquiry
                        </x-ui.button>
                        <p class="text-xs text-center text-slate-500 mt-4">
                            We usually respond within 24 business hours.
                        </p>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layout.app>
