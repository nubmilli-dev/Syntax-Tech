<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrainingRegistrationRequest;
use App\Models\TrainingCourse;
use App\Services\LeadService;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $courses = TrainingCourse::where('is_active', true)->get();
        return view('pages.services.training.index', compact('courses'));
    }

    public function register(Request $request)
    {
        $selectedCourseId = $request->query('course');
        $courses = TrainingCourse::where('is_active', true)->with(['batches' => function($query) {
            $query->whereIn('status', ['upcoming', 'ongoing'])->orderBy('start_date', 'asc');
        }])->get();
        
        return view('pages.start.training', compact('courses', 'selectedCourseId'));
    }

    public function storeRegistration(StoreTrainingRegistrationRequest $request, LeadService $leadService)
    {
        $validated = $request->validated();

        $leadData = [
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
        ];

        $trainingData = [
            'training_course_id' => $validated['training_course_id'],
            'training_batch_id' => $validated['training_batch_id'] ?? null,
            'participant_type' => $validated['participant_type'],
            'participant_count' => $validated['participant_count'],
            'additional_requirements' => $validated['additional_requirements'] ?? null,
        ];

        $lead = $leadService->createTrainingLead($leadData, $trainingData);

        return redirect()->route('training.register.success')->with('reference', $lead->reference_number);
    }
    
    public function success()
    {
        if (!session()->has('reference')) {
            return redirect()->route('training.index');
        }
        
        return view('pages.start.success', ['reference' => session('reference')]);
    }
}
