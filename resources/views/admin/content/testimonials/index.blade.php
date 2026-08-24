<x-layout.admin title="Testimonials">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-primary-900">Testimonials</h1>
        <a href="{{ route('admin.content.testimonials.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-secondary-500 text-white rounded-md hover:bg-secondary-600 focus:outline-none focus:ring-2 focus:ring-secondary-500 shadow-sm text-sm font-medium">
            Add New Testimonial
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Client</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Company/Position</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Featured</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @forelse($testimonials as $testimonial)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($testimonial->avatar_path)
                                    <div class="h-10 w-10 flex-shrink-0 mr-3">
                                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($testimonial->avatar_path) }}" alt="">
                                    </div>
                                @else
                                    <div class="h-10 w-10 flex-shrink-0 mr-3 bg-slate-200 rounded-full flex items-center justify-center text-slate-500 font-bold">
                                        {{ substr($testimonial->client_name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="text-sm font-medium text-primary-900">{{ $testimonial->client_name }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-primary-900">{{ $testimonial->client_company ?? 'N/A' }}</div>
                            <div class="text-xs text-slate-500">{{ $testimonial->client_position }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            @if($testimonial->is_featured)
                                <span class="text-success font-semibold">Yes</span>
                            @else
                                <span class="text-slate-400">No</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.content.testimonials.edit', $testimonial) }}" class="text-accent-600 hover:text-accent-900 mr-3">Edit</a>
                            <form action="{{ route('admin.content.testimonials.destroy', $testimonial) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-slate-500">No testimonials found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
        @if($testimonials->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
</x-layout.admin>
