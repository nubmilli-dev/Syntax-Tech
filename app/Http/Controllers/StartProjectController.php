<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGeneralInquiryRequest;
use App\Services\LeadService;

class StartProjectController extends Controller
{
    public function index()
    {
        return view('pages.start.index');
    }

    public function general()
    {
        return view('pages.start.general');
    }

    public function storeGeneral(StoreGeneralInquiryRequest $request, LeadService $leadService)
    {
        $validated = $request->validated();

        $leadData = [
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'] ?? null,
        ];

        $generalData = [
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
        ];

        $lead = $leadService->createGeneralLead($leadData, $generalData);

        return redirect()->route('start.general.success')->with('reference', $lead->reference_number);
    }
    
    public function success()
    {
        if (!session()->has('reference')) {
            return redirect()->route('start.index');
        }
        
        return view('pages.start.success', ['reference' => session('reference')]);
    }
}
