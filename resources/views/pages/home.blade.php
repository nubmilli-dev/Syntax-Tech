<x-layout.app title="Syntax Technology | Print. Learn. Build.">
    <!-- 1. High-Impact Hero -->
    <section class="relative bg-primary-900 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-accent-500 via-primary-900 to-primary-900"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 lg:py-40 flex flex-col items-start">
            <span class="text-accent-500 font-semibold tracking-wider uppercase text-sm mb-4">Creative, Skills and Digital Solutions</span>
            <h1 class="text-4xl md:text-6xl font-heading font-extrabold tracking-tight leading-tight mb-6 max-w-3xl">
                We design brands, train professionals, and build custom software.
            </h1>
            <p class="text-lg md:text-xl text-slate-300 mb-10 max-w-2xl leading-relaxed">
                Syntax Technology is a unified technology and creative agency based in Ethiopia. We bridge the gap between physical branding and digital transformation.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <x-ui.button variant="primary" href="/start">
                    Start a Project
                </x-ui.button>
                <x-ui.button variant="outline" href="#services" class="border-slate-600 text-white hover:bg-slate-800">
                    Explore Our Services
                </x-ui.button>
            </div>
        </div>
    </section>

    <!-- 2. Three Service Gateways -->
    <section id="services" class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-primary-900 mb-4">Three Business Engines. One Standard of Quality.</h2>
                <p class="text-lg text-primary-600 max-w-2xl mx-auto">Select a path to discover how we can accelerate your business or career.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- PRINT -->
                <a href="/services/printing" class="group block">
                    <x-ui.card class="h-full border-t-4 border-t-secondary-500 transition-transform duration-300 group-hover:-translate-y-1 group-hover:shadow-md p-8">
                        <div class="w-12 h-12 bg-secondary-50 text-secondary-600 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-primary-900 mb-3 group-hover:text-secondary-600 transition-colors">PRINT.</h3>
                        <p class="text-primary-600 mb-6 line-clamp-3">Commercial printing, large format signage, and corporate branding materials manufactured with precision.</p>
                        <span class="text-sm font-semibold text-secondary-600 flex items-center">
                            Request a Quote 
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </span>
                    </x-ui.card>
                </a>

                <!-- LEARN -->
                <a href="/services/training" class="group block">
                    <x-ui.card class="h-full border-t-4 border-t-accent-500 transition-transform duration-300 group-hover:-translate-y-1 group-hover:shadow-md p-8">
                        <div class="w-12 h-12 bg-cyan-50 text-accent-500 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-primary-900 mb-3 group-hover:text-accent-500 transition-colors">LEARN.</h3>
                        <p class="text-primary-600 mb-6 line-clamp-3">Practical, instructor-led computer training programs designed to build employable technical skills.</p>
                        <span class="text-sm font-semibold text-accent-500 flex items-center">
                            View Courses
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </span>
                    </x-ui.card>
                </a>

                <!-- BUILD -->
                <a href="/services/software" class="group block">
                    <x-ui.card class="h-full border-t-4 border-t-primary-900 transition-transform duration-300 group-hover:-translate-y-1 group-hover:shadow-md p-8">
                        <div class="w-12 h-12 bg-slate-100 text-primary-900 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-primary-900 mb-3 group-hover:text-primary-600 transition-colors">BUILD.</h3>
                        <p class="text-primary-600 mb-6 line-clamp-3">Custom web applications, business automation systems, and high-performance websites engineered for scale.</p>
                        <span class="text-sm font-semibold text-primary-900 flex items-center">
                            Request Consultation
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </span>
                    </x-ui.card>
                </a>
            </div>
        </div>
    </section>

    <!-- 3. Proof and Credibility -->
    <section class="py-16 bg-surface border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-4xl font-heading font-extrabold text-primary-900">[500+]</p>
                    <p class="text-sm font-medium text-primary-600 mt-2">Projects Delivered</p>
                </div>
                <div>
                    <p class="text-4xl font-heading font-extrabold text-primary-900">[1.2k]</p>
                    <p class="text-sm font-medium text-primary-600 mt-2">Students Trained</p>
                </div>
                <div>
                    <p class="text-4xl font-heading font-extrabold text-primary-900">[10+]</p>
                    <p class="text-sm font-medium text-primary-600 mt-2">Years of Experience</p>
                </div>
                <div>
                    <p class="text-4xl font-heading font-extrabold text-primary-900">[50+]</p>
                    <p class="text-sm font-medium text-primary-600 mt-2">Enterprise Clients</p>
                </div>
            </div>
            <p class="text-xs text-center text-slate-400 mt-6">* Statistics represent placeholder data pending verified business records.</p>
        </div>
    </section>

    <!-- 4. Featured Work & 5. Why Syntax -->
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-16">
                <!-- Why Syntax -->
                <div class="w-full md:w-1/3">
                    <h2 class="text-3xl font-heading font-bold text-primary-900 mb-6">Why Syntax Technology?</h2>
                    <div class="space-y-8">
                        <div>
                            <h4 class="text-lg font-bold text-primary-900 mb-2">Local Context, Global Standards</h4>
                            <p class="text-primary-600 text-sm leading-relaxed">We understand the Ethiopian business landscape. We deliver infrastructure that works reliably under local constraints without compromising on modern technical standards.</p>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-primary-900 mb-2">Unified Execution</h4>
                            <p class="text-primary-600 text-sm leading-relaxed">Instead of juggling a separate printing vendor, IT trainer, and software developer, you get a single accountable technology partner.</p>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-primary-900 mb-2">Practical Competence</h4>
                            <p class="text-primary-600 text-sm leading-relaxed">No generic marketing fluff. We solve concrete problems: manufacturing physical assets, skilling up workforces, and deploying functional software.</p>
                        </div>
                    </div>
                    <div class="mt-8">
                        <x-ui.button variant="outline" href="/about">Read Our Story</x-ui.button>
                    </div>
                </div>

                <!-- Featured Work Grid -->
                <div class="w-full md:w-2/3">
                    <div class="flex justify-between items-end mb-8">
                        <h3 class="text-2xl font-heading font-bold text-primary-900">Recent Work</h3>
                        <a href="/portfolio" class="text-secondary-600 font-semibold text-sm hover:underline">View Portfolio &rarr;</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @forelse($portfolioProjects as $project)
                        <a href="#" class="group block overflow-hidden rounded-xl bg-surface border border-slate-200">
                            <div class="aspect-w-16 aspect-h-9 bg-slate-100 relative">
                                @if($project->image_path)
                                    <img src="{{ Storage::url($project->image_path) }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $project->title }}">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center text-slate-400 font-medium">
                                        [No Image]
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-bold @if($project->service_category == 'printing') text-secondary-500 @elseif($project->service_category == 'training') text-accent-500 @else text-primary-900 @endif uppercase tracking-wider">{{ $project->service_category }}</span>
                                <h4 class="text-lg font-bold text-primary-900 mt-1 group-hover:text-secondary-600 transition-colors">{{ $project->title }}</h4>
                                <p class="text-sm text-primary-600 mt-2 line-clamp-2">{{ Str::limit($project->description, 100) }}</p>
                            </div>
                        </a>
                        @empty
                        <!-- Placeholder Work Item 1 -->
                        <a href="/start" class="group block overflow-hidden rounded-xl bg-surface border border-slate-200">
                            <div class="aspect-w-16 aspect-h-9 bg-slate-100 relative">
                                <div class="absolute inset-0 flex items-center justify-center text-slate-400 font-medium">
                                    [Project Image Placeholder]
                                </div>
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-bold text-accent-500 uppercase tracking-wider">Software</span>
                                <h4 class="text-lg font-bold text-primary-900 mt-1 group-hover:text-secondary-600 transition-colors">ERP System Modernization</h4>
                                <p class="text-sm text-primary-600 mt-2 line-clamp-2">Complete digital overhaul for a leading Addis Ababa logistics firm.</p>
                            </div>
                        </a>
                        
                        <!-- Placeholder Work Item 2 -->
                        <a href="/start" class="group block overflow-hidden rounded-xl bg-surface border border-slate-200">
                            <div class="aspect-w-16 aspect-h-9 bg-slate-100 relative">
                                <div class="absolute inset-0 flex items-center justify-center text-slate-400 font-medium">
                                    [Project Image Placeholder]
                                </div>
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-bold text-secondary-500 uppercase tracking-wider">Printing</span>
                                <h4 class="text-lg font-bold text-primary-900 mt-1 group-hover:text-secondary-600 transition-colors">Corporate Rebranding Kit</h4>
                                <p class="text-sm text-primary-600 mt-2 line-clamp-2">High-volume brochure and signage production for retail expansion.</p>
                            </div>
                        </a>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6 & 7. Focused Promotions -->
    <section class="border-t border-slate-200">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <!-- Training Promo -->
            <div class="bg-surface py-24 px-4 sm:px-12 lg:px-24 flex flex-col justify-center">
                <span class="text-accent-500 font-bold uppercase tracking-wider text-sm mb-2">Syntax Academy</span>
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-primary-900 mb-6">Master the tools that run modern businesses.</h2>
                <p class="text-lg text-primary-600 mb-8 leading-relaxed">
                    We offer structured, intensive courses in Graphic Design, Web Development, Basic Computer Skills, and Advanced Networking. Taught by active industry practitioners.
                </p>
                <ul class="space-y-4 mb-8 text-primary-900 font-medium">
                    <li class="flex items-center"><svg class="w-5 h-5 text-success mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Small class sizes for personalized attention.</li>
                    <li class="flex items-center"><svg class="w-5 h-5 text-success mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Project-based curriculum.</li>
                    <li class="flex items-center"><svg class="w-5 h-5 text-success mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Official certification upon completion.</li>
                </ul>
                <div>
                    <x-ui.button variant="outline" href="/services/training" class="w-full sm:w-auto">Browse Course Catalog</x-ui.button>
                </div>
            </div>

            <!-- Software Promo -->
            <div class="bg-primary-900 text-white py-24 px-4 sm:px-12 lg:px-24 flex flex-col justify-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-accent-500 via-primary-900 to-primary-900"></div>
                <div class="relative z-10">
                    <span class="text-secondary-500 font-bold uppercase tracking-wider text-sm mb-2">Syntax Engineering</span>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold mb-6">Stop adapting to off-the-shelf software.</h2>
                    <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                        If your current processes involve moving data between spreadsheets and manual data entry, you are losing money. We build secure, custom web applications that map exactly to your operational workflows.
                    </p>
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-slate-800 p-4 rounded-lg border border-slate-700">
                            <h4 class="font-bold text-white">Database Design</h4>
                            <p class="text-xs text-slate-400 mt-1">Structured data architecture.</p>
                        </div>
                        <div class="bg-slate-800 p-4 rounded-lg border border-slate-700">
                            <h4 class="font-bold text-white">API Integration</h4>
                            <p class="text-xs text-slate-400 mt-1">Connecting disparate systems.</p>
                        </div>
                    </div>
                    <div>
                        <x-ui.button variant="primary" href="/start" class="w-full sm:w-auto text-primary-900">Book a Technical Consultation</x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Trust Evidence -->
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-heading font-bold text-center text-primary-900 mb-16">Trusted by businesses across Ethiopia.</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($testimonials as $testimonial)
                <x-ui.card class="p-8">
                    <div class="flex items-center mb-6">
                        @if($testimonial->avatar_path)
                            <div class="w-12 h-12 rounded-full overflow-hidden">
                                <img src="{{ Storage::url($testimonial->avatar_path) }}" class="w-full h-full object-cover" alt="{{ $testimonial->client_name }}">
                            </div>
                        @else
                            <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center text-slate-500 font-bold text-lg">
                                {{ substr($testimonial->client_name, 0, 1) }}
                            </div>
                        @endif
                        <div class="ml-4">
                            <p class="text-sm font-bold text-primary-900">{{ $testimonial->client_name }}</p>
                            <p class="text-xs text-primary-600">{{ $testimonial->client_position }}{{ $testimonial->client_company ? ', ' . $testimonial->client_company : '' }}</p>
                        </div>
                    </div>
                    <p class="text-primary-600 text-sm leading-relaxed italic">
                        "{{ $testimonial->content }}"
                    </p>
                </x-ui.card>
                @empty
                <!-- Testimonial Placeholder -->
                <x-ui.card class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-slate-200 rounded-full"></div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-primary-900">[Client Name]</p>
                            <p class="text-xs text-primary-600">[Position, Company]</p>
                        </div>
                    </div>
                    <p class="text-primary-600 text-sm leading-relaxed italic">
                        "[Placeholder testimonial text regarding the quality and timeliness of the printing and advertising services delivered by Syntax Technology.]"
                    </p>
                </x-ui.card>
                
                <x-ui.card class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-slate-200 rounded-full"></div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-primary-900">[Client Name]</p>
                            <p class="text-xs text-primary-600">[Position, Company]</p>
                        </div>
                    </div>
                    <p class="text-primary-600 text-sm leading-relaxed italic">
                        "[Placeholder testimonial text regarding a successful software deployment and the professionalism of the engineering team.]"
                    </p>
                </x-ui.card>

                <x-ui.card class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-slate-200 rounded-full"></div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-primary-900">[Student Name]</p>
                            <p class="text-xs text-primary-600">[Course Completed]</p>
                        </div>
                    </div>
                    <p class="text-primary-600 text-sm leading-relaxed italic">
                        "[Placeholder testimonial text regarding the quality of instruction and practical skills gained at the Syntax training center.]"
                    </p>
                </x-ui.card>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 9. Final Conversion Section -->
    <section class="py-24 bg-accent-500 border-t-8 border-secondary-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-heading font-extrabold text-primary-900 mb-6">Ready to execute?</h2>
            <p class="text-xl text-primary-900/80 mb-10">Whether you need large-scale printing, workforce training, or a custom software solution, we have the infrastructure to deliver.</p>
            <x-ui.button variant="primary" href="/start" class="text-lg px-8 py-4 shadow-lg hover:-translate-y-1">
                Start a Project Today
            </x-ui.button>
        </div>
    </section>
</x-layout.app>
