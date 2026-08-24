<x-layout.admin title="Edit Testimonial">
    <div class="mb-6">
        <a href="{{ route('admin.content.testimonials.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-900">&larr; Back to Testimonials</a>
        <h1 class="text-2xl font-bold text-primary-900 mt-2">Edit Testimonial</h1>
    </div>

    <div class="bg-surface rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
        <form action="{{ route('admin.content.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <x-ui.input id="client_name" name="client_name" label="Client Name" value="{{ old('client_name', $testimonial->client_name) }}" required />
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-ui.input id="client_position" name="client_position" label="Position / Title" value="{{ old('client_position', $testimonial->client_position) }}" />
                <x-ui.input id="client_company" name="client_company" label="Company" value="{{ old('client_company', $testimonial->client_company) }}" />
            </div>
            
            <div class="mb-4">
                <label for="content" class="block text-sm font-semibold text-primary-600 mb-1">Testimonial Content</label>
                <textarea name="content" id="content" rows="5" class="w-full bg-surface border border-slate-300 rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500" required>{{ old('content', $testimonial->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="avatar" class="block text-sm font-semibold text-primary-600 mb-1">Client Avatar (Optional)</label>
                @if($testimonial->avatar_path)
                    <div class="mb-2">
                        <img src="{{ Storage::url($testimonial->avatar_path) }}" class="h-16 w-16 rounded-full object-cover border border-slate-200" alt="Current Avatar">
                    </div>
                @endif
                <input type="file" name="avatar" id="avatar" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-900 hover:file:bg-primary-100" accept="image/*">
                @error('avatar')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4 flex items-center">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" class="rounded border-slate-300 text-accent-500 focus:ring-accent-500 h-4 w-4" @checked(old('is_featured', $testimonial->is_featured))>
                <label for="is_featured" class="ml-2 block text-sm font-medium text-slate-700">Feature on Homepage</label>
            </div>
            
            <div class="pt-4 border-t border-slate-200">
                <x-ui.button type="submit" variant="primary">Update Testimonial</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.admin>
