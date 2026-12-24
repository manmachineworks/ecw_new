<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Booking $booking)
    {
    }

    public function via(object $notifiable): array
    {
        return method_exists($notifiable, 'notifications') ? ['mail', 'database'] : ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Booking confirmation - '.$this->booking->booking_number)
            ->greeting('Hello '.$this->booking->customer->name.',')
            ->line('Your booking has been received successfully.')
            ->line('Service: '.($this->booking->service?->name ?? 'Custom Service'))
            ->line('Scheduled for '.$this->booking->booking_date->format('d M Y').' at '.$this->booking->booking_time)
            ->line('Current status: '.str_replace('_', ' ', ucfirst($this->booking->status)))
            ->action('Track Booking', url('/booking'))
            ->line('Our team will contact you shortly.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'booking_number' => $this->booking->booking_number,
            'status' => $this->booking->status,
        ];
    }
}
