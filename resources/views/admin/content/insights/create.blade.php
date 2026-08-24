<x-layout.admin title="Create Insight">
    <div class="mb-6">
        <a href="{{ route('admin.content.insights.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-900">&larr; Back to Insights</a>
        <h1 class="text-2xl font-bold text-primary-900 mt-2">Write New Insight</h1>
    </div>

    <div class="bg-surface rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-4xl">
        <form action="{{ route('admin.content.insights.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            
            <x-ui.input id="title" name="title" label="Article Title" value="{{ old('title') }}" required />
            
            <div class="mb-4">
                <label for="category" class="block text-sm font-semibold text-primary-600 mb-1">Category</label>
                <select name="category" id="category" class="w-full bg-surface border border-slate-300 rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500" required>
                    <option value="news" @selected(old('category') == 'news')>Company News</option>
                    <option value="tutorial" @selected(old('category') == 'tutorial')>Tutorial / Guide</option>
                    <option value="case_study" @selected(old('category') == 'case_study')>Case Study</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="excerpt" class="block text-sm font-semibold text-primary-600 mb-1">Excerpt / Summary</label>
                <textarea name="excerpt" id="excerpt" rows="2" class="w-full bg-surface border border-slate-300 rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500">{{ old('excerpt') }}</textarea>
                @error('excerpt')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-semibold text-primary-600 mb-1">Full Content (HTML allowed)</label>
                <textarea name="content" id="content" rows="15" class="w-full bg-surface border border-slate-300 rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500 font-mono text-sm" required>{{ old('content') }}</textarea>
                <p class="text-xs text-slate-500 mt-1">Note: Raw HTML can be entered here for advanced formatting.</p>
                @error('content')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="cover_image" class="block text-sm font-semibold text-primary-600 mb-1">Cover Image</label>
                <input type="file" name="cover_image" id="cover_image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-900 hover:file:bg-primary-100" accept="image/*">
                @error('cover_image')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4 flex items-center">
                <input type="checkbox" name="is_published" id="is_published" value="1" class="rounded border-slate-300 text-accent-500 focus:ring-accent-500 h-4 w-4" @checked(old('is_published', false))>
                <label for="is_published" class="ml-2 block text-sm font-medium text-slate-700">Publish Immediately</label>
            </div>
            
            <div class="pt-4 border-t border-slate-200">
                <x-ui.button type="submit" variant="primary">Save Article</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.admin>
