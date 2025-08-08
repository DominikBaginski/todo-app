<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\TaskDueTomorrowNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTaskDueReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $taskId)
    {
    }

    public function handle(): void
    {
        $task = Task::query()->with('user')->find($this->taskId);
        if (!$task || $task->status === 'done') {
            return;
        }
        $task->user?->notify(new TaskDueTomorrowNotification($task));
    }
}


