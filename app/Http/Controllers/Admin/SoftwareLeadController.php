<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;

class SoftwareLeadController extends Controller
{
    public function index()
    {
        $leads = Lead::where('type', 'software')
            ->with(['softwareConsultation'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.leads.software.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        abort_if($lead->type !== 'software', 404);
        
        $lead->load(['softwareConsultation', 'activities.user']);
        
        return view('admin.leads.software.show', compact('lead'));
    }

    public function updateStatus(Request $request, Lead $lead, LeadService $leadService)
    {
        abort_if($lead->type !== 'software', 404);
        
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,qualified,proposal,won,lost',
            'note' => 'nullable|string|max:1000'
        ]);

        $leadService->updateStatus(
            $lead, 
            $validated['status'], 
            $validated['note'], 
            auth()->id()
        );

        return redirect()->route('admin.leads.software.show', $lead)->with('success', 'Status updated successfully.');
    }
}
