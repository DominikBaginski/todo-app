<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskDueTomorrowNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Task $task)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Przypomnienie: zadanie na jutro')
            ->line('Masz zadanie z terminem na jutro:')
            ->line('Nazwa: ' . $this->task->name)
            ->line('Termin: ' . $this->task->due_date->toFormattedDateString())
            ->action('Zobacz zadanie', route('tasks.show', $this->task))
            ->line('Powodzenia!');
    }
}


