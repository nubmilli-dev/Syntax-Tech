<x-layout.app title="Insights - Syntax Technology" description="Latest news, tutorials, and case studies from Syntax Technology.">
    <!-- Hero Section -->
    <section class="bg-primary-900 py-20 text-white relative overflow-hidden">
        <div class="absolute inset-0 z-0">
            <svg class="absolute bottom-0 right-0 transform translate-x-1/3 translate-y-1/3 opacity-10" width="800" height="800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">Insights & News</h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">Discover the latest industry trends, tutorials, and deep-dives from the team at Syntax Technology.</p>
        </div>
    </section>

    <!-- Insights Grid -->
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($insights as $insight)
                <article class="flex flex-col group bg-surface rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-shadow">
                    <a href="{{ route('insights.show', $insight->slug) }}" class="block aspect-w-16 aspect-h-9 bg-slate-100 relative overflow-hidden">
                        @if($insight->cover_image_path)
                            <img src="{{ Storage::url($insight->cover_image_path) }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $insight->title }}">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-slate-400 font-medium">
                                <svg class="w-10 h-10 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                            </div>
                        @endif
                    </a>
                    <div class="p-8 flex flex-col flex-grow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold @if($insight->category == 'news') text-secondary-600 @elseif($insight->category == 'tutorial') text-accent-600 @else text-primary-600 @endif uppercase tracking-wider bg-slate-100 px-3 py-1 rounded-full">
                                {{ str_replace('_', ' ', $insight->category) }}
                            </span>
                            <span class="text-xs text-slate-500 font-medium">{{ $insight->created_at->format('M j, Y') }}</span>
                        </div>
                        <h2 class="text-xl font-heading font-bold text-primary-900 mb-3 group-hover:text-secondary-600 transition-colors">
                            <a href="{{ route('insights.show', $insight->slug) }}">
                                {{ $insight->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-primary-600 leading-relaxed mb-6 flex-grow">
                            {{ $insight->excerpt ?? Str::limit(strip_tags($insight->content), 120) }}
                        </p>
                        <a href="{{ route('insights.show', $insight->slug) }}" class="inline-flex items-center text-sm font-bold text-primary-900 group-hover:text-secondary-600 transition-colors">
                            Read Article 
                            <svg class="ml-1.5 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </article>
                @empty
                <div class="col-span-full text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-primary-900">No articles yet</h3>
                    <p class="text-slate-500 text-sm mt-1">Check back soon for our latest updates and insights.</p>
                </div>
                @endforelse
            </div>
            
            @if($insights->hasPages())
            <div class="mt-16">
                {{ $insights->links() }}
            </div>
            @endif
        </div>
    </section>
</x-layout.app>
