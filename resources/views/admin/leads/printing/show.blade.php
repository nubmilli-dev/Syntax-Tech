<x-layout.app title="{{ $lead->reference_number }} | Admin">
    <div class="bg-surface border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <a href="{{ route('admin.leads.printing.index') }}" class="text-sm text-primary-600 hover:text-primary-900 mb-2 inline-flex items-center">
                        &larr; Back to Requests
                    </a>
                    <h1 class="text-2xl font-heading font-bold text-primary-900 flex items-center gap-3">
                        Request {{ $lead->reference_number }}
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
                    </h1>
                    <p class="text-sm text-primary-600 mt-1">Submitted on {{ $lead->created_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-success/10 border border-success/20 rounded-md text-success text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Specifications -->
                    <x-ui.card class="p-6">
                        <h2 class="text-lg font-bold text-primary-900 mb-4 border-b border-slate-200 pb-2">Printing Specifications</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Product Type</span>
                                <span class="block text-sm font-medium text-primary-900 mt-1">{{ $lead->printingRequest->product_type }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Required Deadline</span>
                                <span class="block text-sm font-medium text-primary-900 mt-1">{{ $lead->printingRequest->deadline ? $lead->printingRequest->deadline->format('M d, Y') : 'Not specified' }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Size/Dimensions</span>
                                <span class="block text-sm font-medium text-primary-900 mt-1">{{ $lead->printingRequest->size ?? 'Not specified' }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Quantity</span>
                                <span class="block text-sm font-medium text-primary-900 mt-1">{{ $lead->printingRequest->quantity ?? 'Not specified' }}</span>
                            </div>
                            <div class="md:col-span-2 mt-4">
                                <span class="block text-xs font-medium text-slate-500 uppercase mb-2">Description</span>
                                <div class="bg-slate-50 p-4 rounded-md text-sm text-primary-900 whitespace-pre-wrap border border-slate-200">{{ $lead->printingRequest->description }}</div>
                            </div>
                            @if($lead->printingRequest->file_path)
                            <div class="md:col-span-2 mt-2">
                                <span class="block text-xs font-medium text-slate-500 uppercase mb-2">Attachment</span>
                                <a href="{{ route('admin.download', ['path' => $lead->printingRequest->file_path]) }}" target="_blank" class="inline-flex items-center text-sm font-medium text-accent-500 hover:text-accent-600">
                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                    View / Download File
                                </a>
                            </div>
                            @endif
                        </div>
                    </x-ui.card>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Contact Info -->
                    <x-ui.card class="p-6 border-t-4 border-t-primary-900">
                        <h2 class="text-lg font-bold text-primary-900 mb-4 border-b border-slate-200 pb-2">Client Details</h2>
                        <div class="space-y-4">
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Name</span>
                                <span class="block text-sm font-medium text-primary-900 mt-1">{{ $lead->contact_name }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Email</span>
                                <a href="mailto:{{ $lead->contact_email }}" class="block text-sm font-medium text-accent-500 mt-1 hover:underline">{{ $lead->contact_email }}</a>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-slate-500 uppercase">Phone</span>
                                @if($lead->contact_phone)
                                    <a href="tel:{{ $lead->contact_phone }}" class="block text-sm font-medium text-accent-500 mt-1 hover:underline">{{ $lead->contact_phone }}</a>
                                @else
                                    <span class="block text-sm font-medium text-primary-600 mt-1">Not provided</span>
                                @endif
                            </div>
                        </div>
                    </x-ui.card>

                    <!-- Update Status -->
                    <x-ui.card class="p-6 bg-slate-50 border border-slate-200 shadow-none">
                        <h2 class="text-lg font-bold text-primary-900 mb-4 border-b border-slate-200 pb-2">Update Status</h2>
                        <form action="{{ route('admin.leads.printing.update-status', $lead) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="status" class="block text-sm font-medium text-primary-900 mb-1">Status Pipeline</label>
                                <select id="status" name="status" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                                    <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New Request</option>
                                    <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="qualified" {{ $lead->status == 'qualified' ? 'selected' : '' }}>Qualified (Details Confirmed)</option>
                                    <option value="proposal" {{ $lead->status == 'proposal' ? 'selected' : '' }}>Quote Sent</option>
                                    <option value="won" {{ $lead->status == 'won' ? 'selected' : '' }}>Won (In Production)</option>
                                    <option value="lost" {{ $lead->status == 'lost' ? 'selected' : '' }}>Lost / Cancelled</option>
                                </select>
                            </div>
                            <div>
                                <label for="note" class="block text-sm font-medium text-primary-900 mb-1">Internal Note (Optional)</label>
                                <textarea id="note" name="note" rows="2" class="w-full rounded-md border-slate-300 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm" placeholder="e.g. Sent quote for 5,000 ETB..."></textarea>
                            </div>
                            <x-ui.button variant="primary" type="submit" class="w-full justify-center">
                                Save Update
                            </x-ui.button>
                        </form>
                    </x-ui.card>
                    
                    <!-- Activity Log -->
                    @if($lead->activities->count() > 0)
                        <div class="mt-8">
                            <h3 class="text-sm font-bold text-primary-900 mb-4 tracking-wide uppercase">Activity Log</h3>
                            <ul class="space-y-4 relative before:absolute before:inset-0 before:ml-2 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">
                                @foreach($lead->activities as $activity)
                                    <li class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                        <!-- Icon -->
                                        <div class="flex items-center justify-center w-5 h-5 rounded-full border border-white bg-slate-200 text-slate-500 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                                            <div class="w-1.5 h-1.5 bg-slate-500 rounded-full"></div>
                                        </div>
                                        <!-- Card -->
                                        <div class="w-[calc(100%-2.5rem)] md:w-[calc(50%-1.25rem)] p-3 rounded border border-slate-200 bg-white shadow-sm">
                                            <div class="flex items-center justify-between space-x-2 mb-1">
                                                <div class="font-bold text-primary-900 text-xs">Status changed to {{ ucfirst($activity->to_status) }}</div>
                                                <time class="text-[10px] font-medium text-primary-600">{{ $activity->created_at->format('M d, h:i A') }}</time>
                                            </div>
                                            @if($activity->note)
                                                <div class="text-xs text-primary-600 mt-2">{{ $activity->note }}</div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
