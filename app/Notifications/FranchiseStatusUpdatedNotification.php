<?php

namespace App\Notifications;

use App\Models\FranchiseApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FranchiseStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly FranchiseApplication $application)
    {
    }

    public function via(object $notifiable): array
    {
        return method_exists($notifiable, 'notifications') ? ['mail', 'database'] : ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Franchise application update')
            ->greeting('Hello '.$this->application->name.',')
            ->line('Your franchise application status is now '.str_replace('_', ' ', ucfirst($this->application->status)).'.')
            ->line('Lead score: '.$this->application->lead_score.'/100')
            ->action('Contact Team', url('/franchise-apply'))
            ->line('Our franchise team will share the next steps soon.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'franchise_application_id' => $this->application->id,
            'status' => $this->application->status,
            'lead_score' => $this->application->lead_score,
        ];
    }
}
