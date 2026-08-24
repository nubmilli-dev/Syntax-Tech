<x-layout.app title="General Inquiries | Admin">
    <div class="bg-surface border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-heading font-bold text-primary-900">General Inquiries</h1>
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
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Name / Contact</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Subject / Message</th>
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
                                        <div class="text-xs text-primary-600 mt-1">{{ $lead->contact_email }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-primary-600">
                                        <div class="font-semibold text-primary-900 mb-1">{{ $lead->generalInquiry->subject ?? 'No Subject' }}</div>
                                        <div class="line-clamp-1 max-w-xs" title="{{ $lead->generalInquiry->message }}">
                                            {{ Str::limit($lead->generalInquiry->message, 50) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @php
                                            $badgeColors = [
                                                'new' => 'bg-blue-100 text-blue-800',
                                                'contacted' => 'bg-yellow-100 text-yellow-800',
                                                'qualified' => 'bg-purple-100 text-purple-800',
                                                'proposal' => 'bg-indigo-100 text-indigo-800',
                                                'won' => 'bg-success/20 text-success',
                                                'lost' => 'bg-slate-100 text-slate-800',
                                            ];
                                            $color = $badgeColors[$lead->status] ?? 'bg-slate-100 text-slate-800';
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                            {{ ucfirst($lead->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.leads.general.show', $lead) }}" class="text-accent-500 hover:text-accent-600">View Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                        No general inquiries found.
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
