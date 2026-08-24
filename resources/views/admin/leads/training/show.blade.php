<x-layout.app title="Registration Details | {{ $lead->reference_number }}">
    <div class="bg-surface border-b border-slate-200 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.leads.training.index') }}" class="text-sm text-primary-600 hover:text-accent-500 mb-2 inline-flex items-center">
                        &larr; Back to Registrations
                    </a>
                    <h1 class="text-2xl font-heading font-bold text-primary-900 flex items-center">
                        {{ $lead->reference_number }}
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
                            $displayStatus = $lead->status === 'won' ? 'Enrolled' : ucfirst($lead->status);
                        @endphp
                        <span class="ml-4 inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $color }}">
                            {{ $displayStatus }}
                        </span>
                    </h1>
                </div>
                <div class="text-sm text-slate-500 text-right">
                    Received: <br> <span class="font-bold text-primary-900">{{ $lead->created_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Registration Info -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <x-ui.card class="p-6 border-t-4 border-t-accent-500">
                        <h2 class="text-lg font-bold text-primary-900 mb-6 border-b border-slate-100 pb-3">Applicant Information</h2>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Name / Organization</p>
                                <p class="font-bold text-primary-900">{{ $lead->contact_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Email Address</p>
                                <p class="font-bold text-primary-900"><a href="mailto:{{ $lead->contact_email }}" class="text-accent-600 hover:underline">{{ $lead->contact_email }}</a></p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Phone Number</p>
                                <p class="font-bold text-primary-900">{{ $lead->contact_phone }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Applicant Type</p>
                                <p class="font-bold text-primary-900 capitalize">
                                    {{ $lead->trainingRegistration->participant_type }} 
                                    @if($lead->trainingRegistration->participant_type === 'organization')
                                        <span class="text-sm text-slate-500 font-normal">({{ $lead->trainingRegistration->participant_count }} participants)</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </x-ui.card>

                    <x-ui.card class="p-6">
                        <h2 class="text-lg font-bold text-primary-900 mb-6 border-b border-slate-100 pb-3">Training Selection</h2>
                        
                        <div class="space-y-6">
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Course</p>
                                <p class="font-bold text-primary-900 text-lg">{{ $lead->trainingRegistration->course->title ?? 'N/A' }}</p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Requested Batch</p>
                                @if($lead->trainingRegistration->batch)
                                    <div class="bg-slate-50 p-4 rounded-md border border-slate-100">
                                        <p class="font-bold text-primary-900">{{ $lead->trainingRegistration->batch->name }}</p>
                                        <div class="text-sm text-primary-600 mt-2 space-y-1">
                                            <p>Starts: {{ $lead->trainingRegistration->batch->start_date->format('M d, Y') }}</p>
                                            <p>Schedule: {{ $lead->trainingRegistration->batch->schedule }}</p>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-primary-600 italic">No specific batch selected (Waitlist / Organization Request)</p>
                                @endif
                            </div>

                            @if($lead->trainingRegistration->additional_requirements)
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Additional Requirements / Notes</p>
                                <div class="bg-slate-50 p-4 rounded-md text-sm text-primary-900">
                                    {{ $lead->trainingRegistration->additional_requirements }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </x-ui.card>

                </div>

                <!-- Right Column: Status Pipeline -->
                <div class="space-y-8">
                    
                    <!-- Update Status -->
                    <x-ui.card class="p-6">
                        <h2 class="text-lg font-bold text-primary-900 mb-4 border-b border-slate-100 pb-3">Update Registration Status</h2>
                        <form action="{{ route('admin.leads.training.status', $lead) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Pipeline Stage</label>
                                    <select name="status" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                                        <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                                        <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="qualified" {{ $lead->status === 'qualified' ? 'selected' : '' }}>Qualified</option>
                                        <option value="proposal" {{ $lead->status === 'proposal' ? 'selected' : '' }}>Invoice / Proposal Sent</option>
                                        <option value="won" {{ $lead->status === 'won' ? 'selected' : '' }}>Enrolled (Won)</option>
                                        <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Dropped (Lost)</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Internal Note (Optional)</label>
                                    <textarea name="note" rows="2" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" placeholder="Reason for change..."></textarea>
                                </div>
                                
                                <x-ui.button variant="primary" type="submit" class="w-full justify-center text-sm">
                                    Update Status
                                </x-ui.button>
                            </div>
                        </form>
                    </x-ui.card>

                    <!-- Activity Log -->
                    <x-ui.card class="p-6">
                        <h2 class="text-lg font-bold text-primary-900 mb-4 border-b border-slate-100 pb-3">Activity Log</h2>
                        <div class="flow-root">
                            <ul role="list" class="-mb-8">
                                @forelse($lead->activities as $index => $activity)
                                    <li>
                                        <div class="relative pb-8">
                                            @if($index !== $lead->activities->count() - 1)
                                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                            @endif
                                            <div class="relative flex space-x-3">
                                                <div>
                                                    <span class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center ring-8 ring-white">
                                                        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    </span>
                                                </div>
                                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                                    <div>
                                                        <p class="text-sm text-slate-500">
                                                            Status changed to <span class="font-medium text-primary-900">{{ ucfirst($activity->to_status) }}</span>
                                                        </p>
                                                        @if($activity->note)
                                                            <p class="mt-1 text-sm text-slate-700 italic">"{{ $activity->note }}"</p>
                                                        @endif
                                                    </div>
                                                    <div class="whitespace-nowrap text-right text-xs text-slate-500">
                                                        {{ $activity->created_at->diffForHumans() }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <p class="text-sm text-slate-500">No activity recorded yet.</p>
                                @endforelse
                            </ul>
                        </div>
                    </x-ui.card>

                </div>
            </div>
        </div>
    </div>
</x-layout.app>
