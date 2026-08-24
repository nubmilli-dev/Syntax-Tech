<x-layout.app title="Request a Print Quote | Syntax Technology">
    <div class="bg-surface border-b border-slate-200 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-heading font-bold text-primary-900">Printing & Advertising Request</h1>
            <p class="mt-4 text-primary-600">Provide details about your project to receive an accurate quotation.</p>
        </div>
    </div>

    <div class="py-12 bg-background">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.card class="p-8 border-t-4 border-t-secondary-500">
                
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

                <form action="{{ route('printing.quote.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- Contact Info -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">1. Contact Information</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <label for="contact_name" class="block text-sm font-medium text-primary-900 mb-1">Full Name or Company <span class="text-error">*</span></label>
                                <x-ui.input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required />
                            </div>
                            <div class="col-span-1">
                                <label for="contact_email" class="block text-sm font-medium text-primary-900 mb-1">Email Address <span class="text-error">*</span></label>
                                <x-ui.input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" required />
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label for="contact_phone" class="block text-sm font-medium text-primary-900 mb-1">Phone Number</label>
                                <x-ui.input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" />
                            </div>
                        </div>
                    </div>

                    <!-- Project Details -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">2. Project Specifications</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label for="product_type" class="block text-sm font-medium text-primary-900 mb-1">Product / Service Type <span class="text-error">*</span></label>
                                <select id="product_type" name="product_type" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required>
                                    <option value="" disabled {{ old('product_type') ? '' : 'selected' }}>Select an option...</option>
                                    <option value="Large Format (Banner, Sticker, etc)" {{ old('product_type') == 'Large Format (Banner, Sticker, etc)' ? 'selected' : '' }}>Large Format (Banner, Sticker, etc)</option>
                                    <option value="Signage (Lightbox, 3D Letters)" {{ old('product_type') == 'Signage (Lightbox, 3D Letters)' ? 'selected' : '' }}>Signage (Lightbox, 3D Letters)</option>
                                    <option value="Corporate (Brochures, Profiles)" {{ old('product_type') == 'Corporate (Brochures, Profiles)' ? 'selected' : '' }}>Corporate (Brochures, Profiles)</option>
                                    <option value="Promotional (T-Shirts, Mugs, Gifts)" {{ old('product_type') == 'Promotional (T-Shirts, Mugs, Gifts)' ? 'selected' : '' }}>Promotional (T-Shirts, Mugs, Gifts)</option>
                                    <option value="Other" {{ old('product_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            
                            <div class="col-span-1">
                                <label for="size" class="block text-sm font-medium text-primary-900 mb-1">Size / Dimensions</label>
                                <x-ui.input id="size" name="size" type="text" placeholder="e.g. 2m x 1m, A4" value="{{ old('size') }}" />
                            </div>
                            
                            <div class="col-span-1">
                                <label for="quantity" class="block text-sm font-medium text-primary-900 mb-1">Quantity</label>
                                <x-ui.input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity') }}" />
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label for="deadline" class="block text-sm font-medium text-primary-900 mb-1">Required By (Deadline)</label>
                                <x-ui.input id="deadline" name="deadline" type="date" value="{{ old('deadline') }}" />
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-primary-900 mb-1">Detailed Description <span class="text-error">*</span></label>
                                <textarea id="description" name="description" rows="4" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" required placeholder="Describe materials, finishes, or specific requirements...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- File Upload -->
                    <div>
                        <h2 class="text-lg font-bold text-primary-900 border-b border-slate-200 pb-2 mb-4">3. Attachments (Optional)</h2>
                        <div class="col-span-1">
                            <label for="attachment" class="block text-sm font-medium text-primary-900 mb-1">Upload Design or Reference File</label>
                            <input type="file" id="attachment" name="attachment" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-primary-900 hover:file:bg-slate-200" accept=".pdf,.jpg,.jpeg,.png,.ai,.psd,.zip">
                            <p class="mt-2 text-xs text-slate-500">Max file size: 20MB. Accepted formats: PDF, JPG, PNG, AI, PSD, ZIP.</p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200">
                        <x-ui.button variant="primary" type="submit" class="w-full justify-center bg-secondary-500 hover:bg-secondary-600 focus:ring-secondary-500 text-white py-3">
                            Submit Request
                        </x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layout.app>
