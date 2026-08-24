<x-layout.admin title="Portfolio Projects">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-primary-900">Portfolio Projects</h1>
        <a href="{{ route('admin.content.portfolio.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-secondary-500 text-white rounded-md hover:bg-secondary-600 focus:outline-none focus:ring-2 focus:ring-secondary-500 shadow-sm text-sm font-medium">
            Add New Project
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Project</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Featured</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @forelse($projects as $project)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($project->image_path)
                                    <div class="h-10 w-10 flex-shrink-0 mr-3">
                                        <img class="h-10 w-10 rounded object-cover" src="{{ Storage::url($project->image_path) }}" alt="">
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-primary-900">{{ $project->title }}</div>
                                    <div class="text-sm text-slate-500">{{ $project->client_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize bg-slate-100 text-slate-800">
                                {{ $project->service_category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            @if($project->is_featured)
                                <span class="text-success font-semibold">Yes</span>
                            @else
                                <span class="text-slate-400">No</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.content.portfolio.edit', $project) }}" class="text-accent-600 hover:text-accent-900 mr-3">Edit</a>
                            <form action="{{ route('admin.content.portfolio.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-slate-500">No projects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
        @if($projects->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</x-layout.admin>
