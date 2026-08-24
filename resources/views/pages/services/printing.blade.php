<x-layout.app title="Printing & Advertising | Syntax Technology" description="High-quality commercial printing, corporate branding, and large format signage solutions in Ethiopia.">
    <!-- Hero Section -->
    <section class="bg-primary-900 text-white py-20 border-b-8 border-secondary-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-secondary-500 font-bold uppercase tracking-wider text-sm mb-4 block">Physical Branding</span>
                <h1 class="text-4xl md:text-5xl font-heading font-extrabold mb-6">Printing & Advertising</h1>
                <p class="text-lg md:text-xl text-slate-300 mb-8 leading-relaxed">
                    We manufacture premium physical assets for your business. From business cards and corporate brochures to large format outdoor signage.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <x-ui.button variant="primary" href="{{ route('printing.quote') }}" class="bg-secondary-500 text-white hover:bg-secondary-600 focus:ring-secondary-500">
                        Request a Quote
                    </x-ui.button>
                    <x-ui.button variant="outline" href="#categories" class="border-slate-600 text-white hover:bg-slate-800">
                        View Services
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-heading font-bold text-primary-900 mb-12 text-center">Our Capabilities</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Large Format -->
                <x-ui.card class="p-8 border-t-4 border-t-secondary-500">
                    <h3 class="text-xl font-heading font-bold text-primary-900 mb-4">Large Format Signage</h3>
                    <ul class="space-y-3 text-primary-600 text-sm">
                        <li class="flex items-start"><svg class="w-5 h-5 text-secondary-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Outdoor Billboards</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-secondary-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Lightboxes & 3D Letters</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-secondary-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Vehicle Branding</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-secondary-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Roll-up Banners & Backdrops</li>
                    </ul>
                </x-ui.card>

                <!-- Corporate Printing -->
                <x-ui.card class="p-8 border-t-4 border-t-primary-900">
                    <h3 class="text-xl font-heading font-bold text-primary-900 mb-4">Corporate Materials</h3>
                    <ul class="space-y-3 text-primary-600 text-sm">
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-900 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Business Cards & ID Badges</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-900 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Company Profiles & Brochures</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-900 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Letterheads & Envelopes</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-900 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Custom Folders & Notebooks</li>
                    </ul>
                </x-ui.card>

                <!-- Promotional Items -->
                <x-ui.card class="p-8 border-t-4 border-t-accent-500">
                    <h3 class="text-xl font-heading font-bold text-primary-900 mb-4">Promotional Gifts</h3>
                    <ul class="space-y-3 text-primary-600 text-sm">
                        <li class="flex items-start"><svg class="w-5 h-5 text-accent-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Custom T-Shirts & Caps</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-accent-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Branded Mugs & Flasks</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-accent-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Pens, Flash Drives & Tech Gifts</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-accent-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Diaries & Calendars</li>
                    </ul>
                </x-ui.card>
            </div>
        </div>
    </section>

    <!-- Portfolio Gallery Placeholder -->
    <section class="py-24 bg-surface border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-heading font-bold text-primary-900 mb-4">Recent Production</h2>
                    <p class="text-primary-600 max-w-2xl">A selection of physical branding materials delivered to our clients.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Portfolio Items (Placeholders) -->
                @for ($i = 1; $i <= 4; $i++)
                <div class="group relative aspect-w-4 aspect-h-3 bg-slate-100 rounded-lg overflow-hidden border border-slate-200">
                    <div class="absolute inset-0 flex items-center justify-center text-slate-400 font-medium text-sm text-center px-4">
                        [Print Project Image {{ $i }}]
                    </div>
                    <div class="absolute inset-0 bg-primary-900/90 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-6">
                        <span class="text-secondary-500 text-xs font-bold uppercase tracking-wider mb-1">Category</span>
                        <h4 class="text-white font-bold">Project Title {{ $i }}</h4>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 bg-background">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-heading font-bold text-primary-900 mb-6">Need a custom print quotation?</h2>
            <p class="text-lg text-primary-600 mb-10">Provide us with your specifications and we will return a detailed estimate.</p>
            <x-ui.button variant="primary" href="{{ route('printing.quote') }}" class="px-8 py-4 bg-secondary-500 text-white hover:bg-secondary-600 focus:ring-secondary-500">
                Start Print Request
            </x-ui.button>
        </div>
    </section>
</x-layout.app>
