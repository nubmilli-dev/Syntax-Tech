<x-layout.app title="Portfolio - Syntax Technology" description="Explore our recent projects in printing, training, and software development.">
    <!-- Hero Section -->
    <section class="bg-primary-900 py-20 text-white relative overflow-hidden">
        <div class="absolute inset-0 z-0">
            <svg class="absolute bottom-0 right-0 transform translate-x-1/3 translate-y-1/3 opacity-10" width="800" height="800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">Our Work</h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">Explore some of our finest projects across printing, software solutions, and technology training for leading organizations in Ethiopia.</p>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                <div class="group flex flex-col bg-surface rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="aspect-w-16 aspect-h-9 bg-slate-100 relative">
                        @if($project->image_path)
                            <img src="{{ Storage::url($project->image_path) }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $project->title }}">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-slate-400 font-medium">
                                [No Image]
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <span class="text-xs font-bold @if($project->service_category == 'printing') text-secondary-500 @elseif($project->service_category == 'training') text-accent-500 @else text-primary-900 @endif uppercase tracking-wider mb-2">{{ str_replace('_', ' ', $project->service_category) }}</span>
                        <h3 class="text-xl font-heading font-bold text-primary-900 mb-2">{{ $project->title }}</h3>
                        <p class="text-xs font-semibold text-slate-500 mb-4 border-b border-slate-100 pb-4">Client: {{ $project->client_name }}</p>
                        <p class="text-sm text-primary-600 leading-relaxed">{{ $project->description }}</p>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-primary-900">Check back soon</h3>
                    <p class="text-slate-500 text-sm mt-1">We are currently updating our portfolio.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-slate-50 border-t border-slate-200">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-2xl md:text-3xl font-heading font-bold text-primary-900 mb-4">Have a project in mind?</h2>
            <p class="text-primary-600 mb-8">Let's collaborate and bring your ideas to life.</p>
            <x-ui.button variant="primary" href="/start">
                Start a Project
            </x-ui.button>
        </div>
    </section>
</x-layout.app>
