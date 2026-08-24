<x-layout.app title="Computer Training | Syntax Technology" description="Practical, instructor-led computer training programs in Addis Ababa designed to build employable technical skills.">
    <!-- Hero Section -->
    <section class="bg-primary-900 text-white py-20 border-b-8 border-accent-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-accent-500 font-bold uppercase tracking-wider text-sm mb-4 block">Syntax Academy</span>
                <h1 class="text-4xl md:text-5xl font-heading font-extrabold mb-6">Computer & Technology Training</h1>
                <p class="text-lg md:text-xl text-slate-300 mb-8 leading-relaxed">
                    Master the tools that run modern businesses. We offer intensive, project-based courses taught by active industry practitioners.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <x-ui.button variant="primary" href="{{ route('training.register') }}" class="bg-accent-500 text-white hover:bg-accent-600 focus:ring-accent-500">
                        View Schedule & Register
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Train With Us -->
    <section class="py-16 bg-surface border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center md:text-left">
                    <div class="w-12 h-12 bg-cyan-50 text-accent-500 rounded-lg flex items-center justify-center mx-auto md:mx-0 mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-primary-900 mb-2">Modern Curriculum</h3>
                    <p class="text-primary-600 text-sm">Our syllabuses are updated regularly to match what employers in Ethiopia actually need right now.</p>
                </div>
                <div class="text-center md:text-left">
                    <div class="w-12 h-12 bg-cyan-50 text-accent-500 rounded-lg flex items-center justify-center mx-auto md:mx-0 mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-primary-900 mb-2">Small Class Sizes</h3>
                    <p class="text-primary-600 text-sm">We strictly limit batch sizes to ensure every student receives personalized attention and hands-on guidance.</p>
                </div>
                <div class="text-center md:text-left">
                    <div class="w-12 h-12 bg-cyan-50 text-accent-500 rounded-lg flex items-center justify-center mx-auto md:mx-0 mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-primary-900 mb-2">Official Certification</h3>
                    <p class="text-primary-600 text-sm">Receive a recognized certificate of completion that validates your practical competency.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Catalog -->
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-heading font-bold text-primary-900 mb-12 text-center">Available Courses</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    <x-ui.card class="flex flex-col h-full border-t-4 border-t-accent-500 hover:shadow-lg transition-shadow">
                        <div class="p-6 flex-grow">
                            <h3 class="text-xl font-heading font-bold text-primary-900 mb-2">{{ $course->title }}</h3>
                            <div class="flex items-center text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">
                                <svg class="w-4 h-4 mr-1 text-accent-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Duration: {{ $course->duration }}
                            </div>
                            <p class="text-primary-600 text-sm leading-relaxed mb-6">{{ $course->description }}</p>
                            
                            @if($course->syllabus)
                                <div class="bg-slate-50 rounded p-4 text-sm text-primary-900">
                                    <span class="font-bold block mb-2 text-xs uppercase tracking-wider text-slate-500">What you will learn:</span>
                                    <ul class="list-disc pl-4 space-y-1">
                                        @foreach(explode("\n", $course->syllabus) as $item)
                                            @if(trim($item))
                                                <li>{{ trim($item) }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <div class="p-6 pt-0 mt-auto border-t border-slate-100 bg-slate-50/50 rounded-b-lg flex justify-between items-center">
                            <a href="{{ route('training.register', ['course' => $course->id]) }}" class="text-accent-600 hover:text-accent-700 font-bold text-sm inline-flex items-center group">
                                Register for this course
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        </div>
                    </x-ui.card>
                @empty
                    <!-- Placeholder data if database is empty -->
                    <x-ui.card class="flex flex-col h-full border-t-4 border-t-accent-500">
                        <div class="p-6 flex-grow">
                            <h3 class="text-xl font-heading font-bold text-primary-900 mb-2">Graphic Design Fundamentals</h3>
                            <div class="flex items-center text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">
                                <svg class="w-4 h-4 mr-1 text-accent-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Duration: 6 Weeks
                            </div>
                            <p class="text-primary-600 text-sm leading-relaxed mb-6">Master Adobe Photoshop and Illustrator. Learn the principles of typography, color theory, and layout design for print and digital media.</p>
                            <div class="bg-slate-50 rounded p-4 text-sm text-primary-900">
                                <span class="font-bold block mb-2 text-xs uppercase tracking-wider text-slate-500">What you will learn:</span>
                                <ul class="list-disc pl-4 space-y-1">
                                    <li>Adobe Photoshop Essentials</li>
                                    <li>Vector Graphics with Illustrator</li>
                                    <li>Print Preparation & Exporting</li>
                                </ul>
                            </div>
                        </div>
                        <div class="p-6 pt-0 mt-auto border-t border-slate-100 bg-slate-50/50 rounded-b-lg">
                            <a href="{{ route('training.register') }}" class="text-accent-600 hover:text-accent-700 font-bold text-sm inline-flex items-center group">
                                Register for this course &rarr;
                            </a>
                        </div>
                    </x-ui.card>

                    <x-ui.card class="flex flex-col h-full border-t-4 border-t-accent-500">
                        <div class="p-6 flex-grow">
                            <h3 class="text-xl font-heading font-bold text-primary-900 mb-2">Modern Web Development</h3>
                            <div class="flex items-center text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">
                                <svg class="w-4 h-4 mr-1 text-accent-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Duration: 3 Months
                            </div>
                            <p class="text-primary-600 text-sm leading-relaxed mb-6">A comprehensive bootcamp covering HTML, CSS, JavaScript, and introductory backend concepts to build responsive websites.</p>
                        </div>
                        <div class="p-6 pt-0 mt-auto border-t border-slate-100 bg-slate-50/50 rounded-b-lg">
                            <a href="{{ route('training.register') }}" class="text-accent-600 hover:text-accent-700 font-bold text-sm inline-flex items-center group">
                                Register for this course &rarr;
                            </a>
                        </div>
                    </x-ui.card>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Organization Training CTA -->
    <section class="bg-primary-900 py-16 text-white border-t-8 border-secondary-500">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-heading font-bold mb-4">Corporate & Group Training</h2>
            <p class="text-lg text-slate-300 mb-8">Do you need to upskill your entire team? We offer customized training programs delivered at your premises or at our academy, specifically tailored to your organizational workflows.</p>
            <x-ui.button variant="primary" href="{{ route('training.register', ['type' => 'organization']) }}" class="bg-secondary-500 text-white hover:bg-secondary-600 focus:ring-secondary-500 border-none">
                Request Corporate Training
            </x-ui.button>
        </div>
    </section>
</x-layout.app>
