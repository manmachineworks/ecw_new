<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdatedNotification extends Notification implements ShouldQueue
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
            ->subject('Booking status updated - '.$this->booking->booking_number)
            ->line('Your booking status is now '.str_replace('_', ' ', ucfirst($this->booking->status)).'.')
            ->line('Scheduled date: '.$this->booking->booking_date->format('d M Y').' '.$this->booking->booking_time)
            ->action('View Booking', url('/booking'))
            ->line('Thank you for choosing Exppress Car Wash.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'status' => $this->booking->status,
        ];
    }
}
