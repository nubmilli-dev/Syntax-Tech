<x-layout.app title="{{ $insight->title }} - Syntax Technology" description="{{ $insight->excerpt }}">
    <!-- Article Header -->
    <section class="bg-primary-900 py-20 text-white border-b-8 border-secondary-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <a href="{{ route('insights') }}" class="inline-flex items-center text-sm text-slate-400 hover:text-white transition-colors mb-8">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to all insights
            </a>
            
            <div class="flex items-center justify-center gap-4 mb-6">
                <span class="text-xs font-bold @if($insight->category == 'news') text-secondary-500 @elseif($insight->category == 'tutorial') text-accent-500 @else text-slate-300 @endif uppercase tracking-wider bg-white/10 px-3 py-1 rounded-full backdrop-blur-sm">
                    {{ str_replace('_', ' ', $insight->category) }}
                </span>
                <span class="text-xs text-slate-400 font-medium">{{ $insight->created_at->format('F j, Y') }}</span>
            </div>
            
            <h1 class="text-3xl md:text-5xl font-heading font-bold mb-6 leading-tight">{{ $insight->title }}</h1>
            
            @if($insight->excerpt)
                <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed">{{ $insight->excerpt }}</p>
            @endif
        </div>
    </section>

    <!-- Cover Image -->
    @if($insight->cover_image_path)
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10 mb-16">
        <div class="rounded-xl overflow-hidden shadow-2xl bg-white aspect-w-16 aspect-h-9 md:aspect-h-7 border-4 border-white">
            <img src="{{ Storage::url($insight->cover_image_path) }}" class="w-full h-full object-cover" alt="{{ $insight->title }}">
        </div>
    </div>
    @else
    <div class="h-16"></div>
    @endif

    <!-- Article Content -->
    <section class="pb-24 pt-8 bg-background">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg prose-slate max-w-none prose-headings:font-heading prose-headings:font-bold prose-headings:text-primary-900 prose-a:text-secondary-600 hover:prose-a:text-secondary-700 prose-img:rounded-xl">
                {!! $insight->content !!}
            </div>
            
            <!-- Share & Navigation -->
            <div class="mt-16 pt-8 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-semibold text-primary-900">Share this article:</span>
                    <!-- Note: Real sharing would use actual URLs via JS or standard sharer links -->
                    <button type="button" class="text-slate-400 hover:text-primary-900 transition-colors">
                        <span class="sr-only">Share on Twitter</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </button>
                    <button type="button" class="text-slate-400 hover:text-primary-900 transition-colors">
                        <span class="sr-only">Share on LinkedIn</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
