<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskShare;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaskShareController extends Controller
{
    public function index(Task $task): View
    {
        $this->authorizeTask($task);
        $shares = $task->shares()->latest()->get();
        return view('tasks.shares', compact('task', 'shares'));
    }

    public function store(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $token = Str::random(64);
        $expiresAt = now()->addDays(7);

        $task->shares()->create([
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);

        return back()->with('status', 'Share link generated');
    }

    public function destroy(Task $task, TaskShare $share): RedirectResponse
    {
        $this->authorizeTask($task);
        abort_unless($share->task_id === $task->id, 404);
        $share->delete();
        return back()->with('status', 'Share link revoked');
    }

    protected function authorizeTask(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }
}


