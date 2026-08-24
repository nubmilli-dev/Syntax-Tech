<x-layout.admin title="Dashboard | Syntax Admin">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <h1 class="text-2xl font-heading font-semibold text-primary-900">Dashboard</h1>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 mt-6">
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                <div class="bg-surface overflow-hidden shadow-sm rounded-lg border border-slate-200">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-slate-500 truncate">Total Leads</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-primary-900">{{ $leadsCount }}</div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface overflow-hidden shadow-sm rounded-lg border border-slate-200">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-slate-500 truncate">Printing & Advertising</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-primary-900">{{ $leadsByType['printing'] ?? 0 }}</div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface overflow-hidden shadow-sm rounded-lg border border-slate-200">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-slate-500 truncate">Training Registrations</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-primary-900">{{ $leadsByType['training'] ?? 0 }}</div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface overflow-hidden shadow-sm rounded-lg border border-slate-200">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-100 rounded-md p-3">
                                <svg class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-slate-500 truncate">Software Consultations</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-primary-900">{{ $leadsByType['software'] ?? 0 }}</div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Leads -->
                <div class="bg-surface shadow-sm rounded-lg border border-slate-200">
                    <div class="px-4 py-5 border-b border-slate-200 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-primary-900">Recent Leads</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Ref / Contact</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Type</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                @forelse($recentLeads as $lead)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-primary-900">{{ $lead->reference_number }}</div>
                                            <div class="text-sm text-slate-500">{{ $lead->contact_name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-slate-900">{{ ucfirst($lead->type) }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-sm text-slate-500">
                                            No leads found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table></div>
                    </div>
                </div>

                <!-- Status Overview -->
                <div class="bg-surface shadow-sm rounded-lg border border-slate-200">
                    <div class="px-4 py-5 border-b border-slate-200 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-primary-900">Pipeline Overview</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @php
                                $statuses = ['new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified', 'proposal' => 'Proposal Sent', 'won' => 'Won', 'lost' => 'Lost'];
                                $maxCount = $leadsCount > 0 ? $leadsCount : 1;
                            @endphp
                            
                            @foreach($statuses as $key => $label)
                                @php
                                    $count = $leadsByStatus[$key] ?? 0;
                                    $percentage = ($count / $maxCount) * 100;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between text-sm mb-1">
                                        <span class="font-medium text-primary-900">{{ $label }}</span>
                                        <span class="text-slate-500">{{ $count }}</span>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2.5">
                                        <div class="bg-accent-500 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-layout.admin>
