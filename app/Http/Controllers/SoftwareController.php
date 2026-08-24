<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSoftwareConsultationRequest;
use App\Services\LeadService;

class SoftwareController extends Controller
{
    public function index()
    {
        return view('pages.services.software.index');
    }

    public function consultation()
    {
        return view('pages.start.software');
    }

    public function storeConsultation(StoreSoftwareConsultationRequest $request, LeadService $leadService)
    {
        $validated = $request->validated();

        $leadData = [
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
        ];

        $softwareData = collect($validated)->except(['contact_name', 'contact_email', 'contact_phone'])->toArray();

        $lead = $leadService->createSoftwareLead($leadData, $softwareData);

        return redirect()->route('software.consultation.success')->with('reference', $lead->reference_number);
    }
    
    public function success()
    {
        if (!session()->has('reference')) {
            return redirect()->route('software.index');
        }
        
        return view('pages.start.success', ['reference' => session('reference')]);
    }
}
