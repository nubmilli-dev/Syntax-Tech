<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;

class PrintingLeadController extends Controller
{
    public function index()
    {
        $leads = Lead::where('type', 'printing')
            ->with('printingRequest')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.leads.printing.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        abort_if($lead->type !== 'printing', 404);
        
        $lead->load(['printingRequest', 'activities.user']);
        
        return view('admin.leads.printing.show', compact('lead'));
    }

    public function updateStatus(Request $request, Lead $lead, LeadService $leadService)
    {
        abort_if($lead->type !== 'printing', 404);
        
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,qualified,proposal,won,lost',
            'note' => 'nullable|string|max:1000'
        ]);

        $leadService->updateStatus(
            $lead, 
            $validated['status'], 
            $validated['note'], 
            auth()->id() // In a real app this uses the logged in admin
        );

        return redirect()->route('admin.leads.printing.show', $lead)->with('success', 'Status updated successfully.');
    }
}
