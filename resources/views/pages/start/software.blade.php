<x-layout.app title="Software Consultation Request | Syntax Technology">
    <div class="bg-surface border-b border-slate-200 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-heading font-bold text-primary-900">Software Consultation Request</h1>
            <p class="mt-4 text-primary-600">Tell us about your business challenge, and we'll help you architect the right digital solution.</p>
        </div>
    </div>

    <div class="py-12 bg-background">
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

                <form action="{{ route('software.consultation.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <!-- 1. Organization Details -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">1. Organization Details</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label for="contact_name" class="block text-sm font-medium text-primary-900 mb-1">Company Name / Primary Contact <span class="text-error">*</span></label>
                                <x-ui.input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required />
                            </div>
                            
                            <div class="col-span-1">
                                <label for="contact_email" class="block text-sm font-medium text-primary-900 mb-1">Email Address <span class="text-error">*</span></label>
                                <x-ui.input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" required />
                            </div>
                            
                            <div class="col-span-1">
                                <label for="contact_phone" class="block text-sm font-medium text-primary-900 mb-1">Phone Number <span class="text-error">*</span></label>
                                <x-ui.input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" required />
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label for="organization_type" class="block text-sm font-medium text-primary-900 mb-1">Organization Type <span class="text-error">*</span></label>
                                <select id="organization_type" name="organization_type" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required>
                                    <option value="" disabled selected>Select an option...</option>
                                    <option value="Small Business" {{ old('organization_type') == 'Small Business' ? 'selected' : '' }}>Small Business</option>
                                    <option value="Medium/Large Enterprise" {{ old('organization_type') == 'Medium/Large Enterprise' ? 'selected' : '' }}>Medium/Large Enterprise</option>
                                    <option value="Government" {{ old('organization_type') == 'Government' ? 'selected' : '' }}>Government / Public Sector</option>
                                    <option value="NGO/Non-Profit" {{ old('organization_type') == 'NGO/Non-Profit' ? 'selected' : '' }}>NGO / Non-Profit</option>
                                    <option value="Startup" {{ old('organization_type') == 'Startup' ? 'selected' : '' }}>Startup / Founder</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Project Requirements -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">2. Project Requirements</h2>
                        <div class="space-y-6">
                            <div>
                                <label for="problem_description" class="block text-sm font-medium text-primary-900 mb-1">What is the main problem you are trying to solve? <span class="text-error">*</span></label>
                                <p class="text-xs text-primary-600 mb-2">Briefly describe the business challenge or the idea for your software.</p>
                                <textarea id="problem_description" name="problem_description" rows="4" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required>{{ old('problem_description') }}</textarea>
                            </div>

                            <div>
                                <label for="current_process" class="block text-sm font-medium text-primary-900 mb-1">How are you currently handling this? (Optional)</label>
                                <p class="text-xs text-primary-600 mb-2">E.g., "Using Excel spreadsheets," "Manual paper records," "Using three different apps."</p>
                                <textarea id="current_process" name="current_process" rows="3" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">{{ old('current_process') }}</textarea>
                            </div>

                            <div>
                                <label for="desired_outcome" class="block text-sm font-medium text-primary-900 mb-1">What is the desired outcome or goal? <span class="text-error">*</span></label>
                                <p class="text-xs text-primary-600 mb-2">What does success look like for this project?</p>
                                <textarea id="desired_outcome" name="desired_outcome" rows="3" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required>{{ old('desired_outcome') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Logistics -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">3. Logistics</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="col-span-1">
                                <label for="estimated_users" class="block text-sm font-medium text-primary-900 mb-1">Estimated Users</label>
                                <select id="estimated_users" name="estimated_users" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                                    <option value="" disabled selected>Select...</option>
                                    <option value="1-10" {{ old('estimated_users') == '1-10' ? 'selected' : '' }}>1-10</option>
                                    <option value="11-50" {{ old('estimated_users') == '11-50' ? 'selected' : '' }}>11-50</option>
                                    <option value="51-200" {{ old('estimated_users') == '51-200' ? 'selected' : '' }}>51-200</option>
                                    <option value="200+" {{ old('estimated_users') == '200+' ? 'selected' : '' }}>200+</option>
                                    <option value="Public SaaS" {{ old('estimated_users') == 'Public SaaS' ? 'selected' : '' }}>Public / SaaS</option>
                                </select>
                            </div>
                            
                            <div class="col-span-1">
                                <label for="timeline" class="block text-sm font-medium text-primary-900 mb-1">Expected Timeline</label>
                                <select id="timeline" name="timeline" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                                    <option value="" disabled selected>Select...</option>
                                    <option value="ASAP" {{ old('timeline') == 'ASAP' ? 'selected' : '' }}>ASAP</option>
                                    <option value="1-3 Months" {{ old('timeline') == '1-3 Months' ? 'selected' : '' }}>1-3 Months</option>
                                    <option value="3-6 Months" {{ old('timeline') == '3-6 Months' ? 'selected' : '' }}>3-6 Months</option>
                                    <option value="Planning Phase" {{ old('timeline') == 'Planning Phase' ? 'selected' : '' }}>Just Planning</option>
                                </select>
                            </div>

                            <div class="col-span-1">
                                <label for="budget_range" class="block text-sm font-medium text-primary-900 mb-1">Budget Range (Optional)</label>
                                <select id="budget_range" name="budget_range" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                                    <option value="" selected>Prefer not to say</option>
                                    <option value="Under 50K ETB" {{ old('budget_range') == 'Under 50K ETB' ? 'selected' : '' }}>Under 50K ETB</option>
                                    <option value="50K - 150K ETB" {{ old('budget_range') == '50K - 150K ETB' ? 'selected' : '' }}>50K - 150K ETB</option>
                                    <option value="150K - 500K ETB" {{ old('budget_range') == '150K - 500K ETB' ? 'selected' : '' }}>150K - 500K ETB</option>
                                    <option value="Over 500K ETB" {{ old('budget_range') == 'Over 500K ETB' ? 'selected' : '' }}>Over 500K ETB</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200">
                        <x-ui.button variant="primary" type="submit" class="w-full justify-center bg-accent-500 hover:bg-accent-600 focus:ring-accent-500 text-white py-3">
                            Submit Consultation Request
                        </x-ui.button>
                        <p class="text-xs text-center text-slate-500 mt-4">
                            We usually respond within 24-48 business hours to schedule an initial discussion.
                        </p>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layout.app>
