<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Task $task)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('New task assigned: '.$this->task->title)
            ->line('A task has been assigned to you.')
            ->line('Priority: '.ucfirst($this->task->priority))
            ->line('Status: '.str_replace('_', ' ', ucfirst($this->task->status)))
            ->line('Due: '.optional($this->task->due_at)->format('d M Y h:i A'))
            ->action('Open Admin Panel', route('admin.tasks.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'status' => $this->task->status,
        ];
    }
}
