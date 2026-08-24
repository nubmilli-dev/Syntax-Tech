<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\User;
use App\Notifications\NewLeadNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class LeadService
{
    public function __construct(
        private readonly ReferenceGeneratorService $referenceGenerator
    ) {}

    private function notifyAdmins(Lead $lead): void
    {
        $admins = User::all();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewLeadNotification($lead));
        }
    }

    public function createPrintingLead(array $leadData, array $printingData): Lead
    {
        return DB::transaction(function () use ($leadData, $printingData) {
            $referenceNumber = $this->referenceGenerator->generate('printing');
            
            $lead = Lead::create([
                'reference_number' => $referenceNumber,
                'type' => 'printing',
                'status' => 'new',
                'contact_name' => $leadData['contact_name'],
                'contact_email' => $leadData['contact_email'],
                'contact_phone' => $leadData['contact_phone'] ?? null,
            ]);

            $lead->printingRequest()->create([
                'product_type' => $printingData['product_type'],
                'size' => $printingData['size'] ?? null,
                'quantity' => $printingData['quantity'] ?? null,
                'deadline' => $printingData['deadline'] ?? null,
                'description' => $printingData['description'],
                'file_path' => $printingData['file_path'] ?? null,
            ]);

            $this->notifyAdmins($lead);

            return $lead;
        });
    }

    public function createTrainingLead(array $leadData, array $trainingData): Lead
    {
        return DB::transaction(function () use ($leadData, $trainingData) {
            $referenceNumber = $this->referenceGenerator->generate('training');
            
            $lead = Lead::create([
                'reference_number' => $referenceNumber,
                'type' => 'training',
                'status' => 'new',
                'contact_name' => $leadData['contact_name'],
                'contact_email' => $leadData['contact_email'],
                'contact_phone' => $leadData['contact_phone'] ?? null,
            ]);

            $lead->trainingRegistration()->create([
                'training_course_id' => $trainingData['training_course_id'],
                'training_batch_id' => $trainingData['training_batch_id'] ?? null,
                'participant_type' => $trainingData['participant_type'],
                'participant_count' => $trainingData['participant_count'] ?? 1,
                'additional_requirements' => $trainingData['additional_requirements'] ?? null,
            ]);

            $this->notifyAdmins($lead);

            return $lead;
        });
    }

    public function createSoftwareLead(array $leadData, array $softwareData): Lead
    {
        return DB::transaction(function () use ($leadData, $softwareData) {
            $referenceNumber = $this->referenceGenerator->generate('software');
            
            $lead = Lead::create([
                'reference_number' => $referenceNumber,
                'type' => 'software',
                'status' => 'new',
                'contact_name' => $leadData['contact_name'],
                'contact_email' => $leadData['contact_email'],
                'contact_phone' => $leadData['contact_phone'] ?? null,
            ]);

            $lead->softwareConsultation()->create([
                'organization_type' => $softwareData['organization_type'],
                'problem_description' => $softwareData['problem_description'],
                'current_process' => $softwareData['current_process'] ?? null,
                'desired_outcome' => $softwareData['desired_outcome'],
                'estimated_users' => $softwareData['estimated_users'] ?? null,
                'timeline' => $softwareData['timeline'] ?? null,
                'budget_range' => $softwareData['budget_range'] ?? null,
            ]);

            $this->notifyAdmins($lead);

            return $lead;
        });
    }

    public function createGeneralLead(array $leadData, array $generalData): Lead
    {
        return DB::transaction(function () use ($leadData, $generalData) {
            $referenceNumber = $this->referenceGenerator->generate('general');
            
            $lead = Lead::create([
                'reference_number' => $referenceNumber,
                'type' => 'general',
                'status' => 'new',
                'contact_name' => $leadData['contact_name'],
                'contact_email' => $leadData['contact_email'],
                'contact_phone' => $leadData['contact_phone'] ?? null,
            ]);

            $lead->generalInquiry()->create([
                'subject' => $generalData['subject'] ?? null,
                'message' => $generalData['message'],
            ]);

            $this->notifyAdmins($lead);

            return $lead;
        });
    }

    public function updateStatus(Lead $lead, string $newStatus, string $note = null, ?int $userId = null): void
    {
        DB::transaction(function () use ($lead, $newStatus, $note, $userId) {
            $oldStatus = $lead->status;
            
            $lead->update(['status' => $newStatus]);

            $lead->activities()->create([
                'user_id' => $userId,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'note' => $note,
            ]);
        });
    }
}

