<x-layout.app title="Start a Project | Syntax Technology">
    <div class="bg-surface border-b border-slate-200 py-12 md:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-5xl font-heading font-extrabold text-primary-900">What do you need?</h1>
            <p class="mt-6 text-lg text-primary-600 max-w-2xl mx-auto">Select the area that best describes your needs, and we'll guide you through the right questions.</p>
        </div>
    </div>

    <div class="py-12 md:py-20 bg-background">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Printing & Advertising -->
                <a href="{{ route('printing.quote') }}" class="group block relative rounded-xl border border-slate-200 bg-white p-8 hover:border-accent-500 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center mb-6 group-hover:bg-accent-50 transition-colors">
                        <svg class="w-7 h-7 text-primary-600 group-hover:text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-900 mb-3 group-hover:text-accent-600 transition-colors">Printing & Advertising</h2>
                    <p class="text-primary-600 mb-6">Request a quote for branding, signage, promotional materials, or high-volume printing services.</p>
                    <div class="flex items-center text-accent-500 font-semibold text-sm uppercase tracking-wider">
                        Start Printing Request <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </div>
                </a>

                <!-- Computer Training -->
                <a href="{{ route('training.register') }}" class="group block relative rounded-xl border border-slate-200 bg-white p-8 hover:border-accent-500 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center mb-6 group-hover:bg-accent-50 transition-colors">
                        <svg class="w-7 h-7 text-primary-600 group-hover:text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-900 mb-3 group-hover:text-accent-600 transition-colors">Computer Training</h2>
                    <p class="text-primary-600 mb-6">Register yourself or your organization for our specialized technology and software training programs.</p>
                    <div class="flex items-center text-accent-500 font-semibold text-sm uppercase tracking-wider">
                        Start Course Registration <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </div>
                </a>

                <!-- Software Solutions -->
                <a href="{{ route('software.consultation') }}" class="group block relative rounded-xl border border-slate-200 bg-white p-8 hover:border-accent-500 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-50 rounded-lg flex items-center justify-center mb-6 group-hover:bg-accent-50 transition-colors">
                        <svg class="w-7 h-7 text-primary-600 group-hover:text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-primary-900 mb-3 group-hover:text-accent-600 transition-colors">Software Solutions</h2>
                    <p class="text-primary-600 mb-6">Request a consultation for custom web applications, automation, or enterprise software development.</p>
                    <div class="flex items-center text-accent-500 font-semibold text-sm uppercase tracking-wider">
                        Start Software Consultation <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </div>
                </a>

                <!-- I am not sure yet -->
                <a href="{{ route('start.general') }}" class="group block relative rounded-xl border border-slate-200 bg-slate-50 p-8 hover:border-slate-300 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-slate-200 rounded-lg flex items-center justify-center mb-6 group-hover:bg-slate-300 transition-colors">
                        <svg class="w-7 h-7 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-3">I am not sure yet</h2>
                    <p class="text-slate-600 mb-6">Have a general question or a unique project that doesn't fit the categories above? Let us know.</p>
                    <div class="flex items-center text-slate-600 font-semibold text-sm uppercase tracking-wider">
                        Send General Inquiry <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </div>
                </a>

            </div>
        </div>
    </div>
</x-layout.app>
