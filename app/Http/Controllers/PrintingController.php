<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrintingQuoteRequest;
use App\Services\LeadService;
use Illuminate\Http\Request;

class PrintingController extends Controller
{
    public function index()
    {
        return view('pages.services.printing');
    }

    public function quote()
    {
        return view('pages.start.printing');
    }

    public function storeQuote(StorePrintingQuoteRequest $request, LeadService $leadService)
    {
        $validated = $request->validated();
        
        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('printing_attachments', 'local');
        }

        $leadData = [
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'] ?? null,
        ];

        $printingData = [
            'product_type' => $validated['product_type'],
            'size' => $validated['size'] ?? null,
            'quantity' => $validated['quantity'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'description' => $validated['description'],
            'file_path' => $filePath,
        ];

        $lead = $leadService->createPrintingLead($leadData, $printingData);

        return redirect()->route('printing.quote.success')->with('reference', $lead->reference_number);
    }
    
    public function success()
    {
        if (!session()->has('reference')) {
            return redirect()->route('printing.index');
        }
        
        return view('pages.start.success', ['reference' => session('reference')]);
    }
}
