<x-layout.app title="Course Registration | Syntax Technology">
    <div class="bg-surface border-b border-slate-200 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-heading font-bold text-primary-900">Training Registration</h1>
            <p class="mt-4 text-primary-600">Secure your spot in an upcoming batch or request custom group training.</p>
        </div>
    </div>

    <div class="py-12 bg-background" x-data="registrationForm({{ $selectedCourseId ?? 'null' }}, {{ json_encode($courses->map(function($c) { return ['id' => $c->id, 'batches' => $c->batches]; })) }})">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.card class="p-8 border-t-4 border-t-accent-500">
                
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

                <form action="{{ route('training.register.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <!-- 1. Applicant Type -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">1. Applicant Type</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none" :class="participantType === 'individual' ? 'border-accent-500 ring-1 ring-accent-500' : 'border-slate-300'">
                                <input type="radio" name="participant_type" value="individual" x-model="participantType" class="sr-only">
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-medium text-primary-900">Individual Student</span>
                                        <span class="mt-1 flex items-center text-sm text-primary-600">Register for yourself.</span>
                                    </span>
                                </span>
                                <svg class="h-5 w-5 text-accent-500" :class="participantType === 'individual' ? 'block' : 'hidden'" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </label>

                            <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none" :class="participantType === 'organization' ? 'border-accent-500 ring-1 ring-accent-500' : 'border-slate-300'">
                                <input type="radio" name="participant_type" value="organization" x-model="participantType" class="sr-only">
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-medium text-primary-900">Organization / Group</span>
                                        <span class="mt-1 flex items-center text-sm text-primary-600">Register multiple employees.</span>
                                    </span>
                                </span>
                                <svg class="h-5 w-5 text-accent-500" :class="participantType === 'organization' ? 'block' : 'hidden'" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                    </div>

                    <!-- 2. Course Selection -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">2. Course Selection</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label for="training_course_id" class="block text-sm font-medium text-primary-900 mb-1">Select Course <span class="text-error">*</span></label>
                                <select id="training_course_id" name="training_course_id" x-model="selectedCourse" @change="updateBatches" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required>
                                    <option value="" disabled>Select a course...</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }} ({{ $course->duration }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Show batch only if Individual -->
                            <div class="col-span-1 md:col-span-2" x-show="participantType === 'individual' && availableBatches.length > 0" x-transition>
                                <label for="training_batch_id" class="block text-sm font-medium text-primary-900 mb-1">Select Batch <span class="text-error">*</span></label>
                                <select id="training_batch_id" name="training_batch_id" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" :required="participantType === 'individual' && availableBatches.length > 0">
                                    <option value="" disabled selected>Select an upcoming schedule...</option>
                                    <template x-for="batch in availableBatches" :key="batch.id">
                                        <option :value="batch.id" x-text="`${batch.name} | Starts: ${new Date(batch.start_date).toLocaleDateString()} | ${batch.schedule}`"></option>
                                    </template>
                                </select>
                            </div>
                            
                            <!-- Show warning if Individual but no batches -->
                            <div class="col-span-1 md:col-span-2 bg-yellow-50 text-yellow-800 p-4 rounded-md text-sm border border-yellow-200" x-show="participantType === 'individual' && selectedCourse && availableBatches.length === 0" x-transition style="display: none;">
                                <strong>Note:</strong> There are no scheduled public batches for this course currently. You can submit the registration to join the waitlist, and we will contact you when a new batch opens.
                            </div>

                            <!-- Show quantity if Organization -->
                            <div class="col-span-1" x-show="participantType === 'organization'" x-transition style="display: none;">
                                <label for="participant_count" class="block text-sm font-medium text-primary-900 mb-1">Estimated Participants <span class="text-error">*</span></label>
                                <x-ui.input id="participant_count" name="participant_count" type="number" min="1" max="100" x-model="participantCount" />
                            </div>
                        </div>
                    </div>

                    <!-- 3. Contact Details -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">3. Contact Details</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <label for="contact_name" class="block text-sm font-medium text-primary-900 mb-1">
                                    <span x-text="participantType === 'organization' ? 'Company Name / Contact Person' : 'Full Name'"></span> <span class="text-error">*</span>
                                </label>
                                <x-ui.input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required />
                            </div>
                            <div class="col-span-1">
                                <label for="contact_email" class="block text-sm font-medium text-primary-900 mb-1">Email Address <span class="text-error">*</span></label>
                                <x-ui.input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" required />
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label for="contact_phone" class="block text-sm font-medium text-primary-900 mb-1">Phone Number <span class="text-error">*</span></label>
                                <x-ui.input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" required />
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label for="additional_requirements" class="block text-sm font-medium text-primary-900 mb-1">Any specific requirements or questions? (Optional)</label>
                                <textarea id="additional_requirements" name="additional_requirements" rows="3" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">{{ old('additional_requirements') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200">
                        <x-ui.button variant="primary" type="submit" class="w-full justify-center bg-accent-500 hover:bg-accent-600 focus:ring-accent-500 text-white py-3">
                            Submit Registration
                        </x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>

    <!-- Alpine Logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('registrationForm', (initialCourseId, courseData) => ({
                participantType: '{{ old('participant_type', request()->query('type') == 'organization' ? 'organization' : 'individual') }}',
                selectedCourse: initialCourseId || '{{ old('training_course_id', '') }}',
                participantCount: '{{ old('participant_count', '1') }}',
                courses: courseData,
                availableBatches: [],

                init() {
                    if (this.selectedCourse) {
                        this.updateBatches();
                    }
                },
                
                updateBatches() {
                    const course = this.courses.find(c => c.id == this.selectedCourse);
                    this.availableBatches = course ? course.batches : [];
                }
            }))
        })
    </script>
</x-layout.app>
