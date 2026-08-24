<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;

class TrainingLeadController extends Controller
{
    public function index()
    {
        $leads = Lead::where('type', 'training')
            ->with(['trainingRegistration.course', 'trainingRegistration.batch'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.leads.training.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        abort_if($lead->type !== 'training', 404);
        
        $lead->load(['trainingRegistration.course', 'trainingRegistration.batch', 'activities.user']);
        
        return view('admin.leads.training.show', compact('lead'));
    }

    public function updateStatus(Request $request, Lead $lead, LeadService $leadService)
    {
        abort_if($lead->type !== 'training', 404);
        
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

        return redirect()->route('admin.leads.training.show', $lead)->with('success', 'Status updated successfully.');
    }
}
