<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class QueueDueTomorrowRemindersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $tomorrow = now()->addDay()->toDateString();
        Task::query()
            ->whereDate('due_date', $tomorrow)
            ->where('status', '!=', 'done')
            ->chunk(100, function ($tasks) {
                foreach ($tasks as $task) {
                    SendTaskDueReminderJob::dispatch($task->id)->onQueue('mail');
                }
            });
    }
}


