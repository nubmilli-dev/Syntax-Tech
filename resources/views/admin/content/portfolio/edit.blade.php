<x-layout.admin title="Edit Portfolio Project">
    <div class="mb-6">
        <a href="{{ route('admin.content.portfolio.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-900">&larr; Back to Portfolio</a>
        <h1 class="text-2xl font-bold text-primary-900 mt-2">Edit Project: {{ $portfolio->title }}</h1>
    </div>

    <div class="bg-surface rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
        <form action="{{ route('admin.content.portfolio.update', $portfolio) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <x-ui.input id="title" name="title" label="Project Title" value="{{ old('title', $portfolio->title) }}" required />
            
            <x-ui.input id="client_name" name="client_name" label="Client Name" value="{{ old('client_name', $portfolio->client_name) }}" />
            
            <div class="mb-4">
                <label for="service_category" class="block text-sm font-semibold text-primary-600 mb-1">Service Category</label>
                <select name="service_category" id="service_category" class="w-full bg-surface border border-slate-300 rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500" required>
                    <option value="printing" @selected(old('service_category', $portfolio->service_category) == 'printing')>Printing & Advertising</option>
                    <option value="training" @selected(old('service_category', $portfolio->service_category) == 'training')>Computer Training</option>
                    <option value="software" @selected(old('service_category', $portfolio->service_category) == 'software')>Software Solutions</option>
                </select>
                @error('service_category')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="description" class="block text-sm font-semibold text-primary-600 mb-1">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full bg-surface border border-slate-300 rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500" required>{{ old('description', $portfolio->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="image" class="block text-sm font-semibold text-primary-600 mb-1">Project Image</label>
                @if($portfolio->image_path)
                    <div class="mb-2">
                        <img src="{{ Storage::url($portfolio->image_path) }}" class="h-20 w-auto rounded border border-slate-200" alt="Current Image">
                    </div>
                @endif
                <input type="file" name="image" id="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-900 hover:file:bg-primary-100" accept="image/*">
                @error('image')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4 flex items-center">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" class="rounded border-slate-300 text-accent-500 focus:ring-accent-500 h-4 w-4" @checked(old('is_featured', $portfolio->is_featured))>
                <label for="is_featured" class="ml-2 block text-sm font-medium text-slate-700">Feature on Homepage</label>
            </div>
            
            <div class="pt-4 border-t border-slate-200 flex gap-3">
                <x-ui.button type="submit" variant="primary">Update Project</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.admin>
