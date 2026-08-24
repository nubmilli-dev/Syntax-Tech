<x-layout.app title="Training Registrations | Admin">
    <div class="bg-surface border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-heading font-bold text-primary-900">Training Registrations</h1>
            </div>
        </div>
    </div>

    <div class="py-8 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.card class="overflow-hidden">
                <div class="overflow-x-auto">
                    <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Reference</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Applicant / Course</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse($leads as $lead)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-primary-900">
                                        {{ $lead->reference_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary-600">
                                        {{ $lead->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary-900">
                                        <div class="font-bold">{{ $lead->contact_name }}</div>
                                        <div class="text-xs text-primary-600 mt-1">{{ $lead->trainingRegistration->course->title ?? 'Unknown Course' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary-600">
                                        @if($lead->trainingRegistration->participant_type === 'organization')
                                            <span class="inline-flex items-center text-xs font-medium text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded">
                                                Group ({{ $lead->trainingRegistration->participant_count }})
                                            </span>
                                        @else
                                            <span class="text-xs">Individual</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            $badgeColors = [
                                                'new' => 'bg-blue-100 text-blue-800',
                                                'contacted' => 'bg-yellow-100 text-yellow-800',
                                                'qualified' => 'bg-purple-100 text-purple-800',
                                                'proposal' => 'bg-indigo-100 text-indigo-800',
                                                'won' => 'bg-success/20 text-success', // Enrolled
                                                'lost' => 'bg-slate-100 text-slate-800',
                                            ];
                                            $color = $badgeColors[$lead->status] ?? 'bg-slate-100 text-slate-800';
                                            $displayStatus = $lead->status === 'won' ? 'Enrolled' : ucfirst($lead->status);
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.leads.training.show', $lead) }}" class="text-accent-500 hover:text-accent-600">View Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                        No training registrations found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>
                
                @if($leads->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $leads->links() }}
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-layout.app>
