<x-layout.admin title="Insights (Blog)">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-primary-900">Insights & News</h1>
        <a href="{{ route('admin.content.insights.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-secondary-500 text-white rounded-md hover:bg-secondary-600 focus:outline-none focus:ring-2 focus:ring-secondary-500 shadow-sm text-sm font-medium">
            Write New Insight
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-success/10 text-success rounded-md border border-success/20">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-surface rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Article</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @forelse($insights as $insight)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-primary-900">{{ $insight->title }}</div>
                            <div class="text-xs text-slate-500">/{{ $insight->slug }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 capitalize">
                            {{ str_replace('_', ' ', $insight->category) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($insight->is_published)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-success/10 text-success">Published</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.content.insights.edit', $insight) }}" class="text-accent-600 hover:text-accent-900 mr-3">Edit</a>
                            <form action="{{ route('admin.content.insights.destroy', $insight) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-slate-500">No articles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
        @if($insights->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $insights->links() }}
            </div>
        @endif
    </div>
</x-layout.admin>
