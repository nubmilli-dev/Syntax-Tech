<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeadNotification extends Notification
{
    public function __construct(
        public readonly Lead $lead
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('admin.dashboard');
        
        // Define specific links based on lead type if we want to deep link
        $typeLabel = ucfirst($this->lead->type);
        
        return (new MailMessage)
                    ->subject("New {$typeLabel} Lead: {$this->lead->reference_number}")
                    ->greeting("Hello,")
                    ->line("A new {$typeLabel} inquiry has been submitted by {$this->lead->contact_name}.")
                    ->line("Reference Number: {$this->lead->reference_number}")
                    ->line("Contact Email: {$this->lead->contact_email}")
                    ->action('View Lead Details', $url)
                    ->line('Please follow up with this lead as soon as possible.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'lead_id' => $this->lead->id,
            'reference_number' => $this->lead->reference_number,
            'type' => $this->lead->type,
        ];
    }
}
