<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Models\Task;
use App\Models\TaskVersion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $query = Task::query()->where('user_id', Auth::id());

        if ($request->filled('priority')) {
            $query->whereIn('priority', (array) $request->input('priority'));
        }
        if ($request->filled('status')) {
            $query->whereIn('status', (array) $request->input('status'));
        }
        if ($request->filled('due_from')) {
            $query->whereDate('due_date', '>=', $request->input('due_from'));
        }
        if ($request->filled('due_to')) {
            $query->whereDate('due_date', '<=', $request->input('due_to'));
        }

        /** @var LengthAwarePaginator $tasks */
        $tasks = $query->orderBy('due_date')->paginate(10)->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(TaskStoreRequest $request): RedirectResponse
    {
        $task = Task::create([
            'user_id' => Auth::id(),
            ...$request->validated(),
        ]);

        $this->storeVersionSnapshot($task);

        return redirect()->route('tasks.index')->with('status', 'Task created');
    }

    public function show(Task $task): View
    {
        $this->authorizeTask($task);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorizeTask($task);
        return view('tasks.edit', compact('task'));
    }

    public function update(TaskUpdateRequest $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $task->update($request->validated());
        $this->storeVersionSnapshot($task);
        return redirect()->route('tasks.index')->with('status', 'Task updated');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $task->delete();
        return redirect()->route('tasks.index')->with('status', 'Task deleted');
    }

    public function versions(Task $task): View
    {
        $this->authorizeTask($task);
        $versions = $task->versions()->orderByDesc('version_number')->get();
        return view('tasks.versions', compact('task', 'versions'));
    }

    protected function authorizeTask(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }

    protected function storeVersionSnapshot(Task $task): void
    {
        $nextVersion = (int) ($task->versions()->max('version_number') ?? 0) + 1;
        TaskVersion::create([
            'task_id' => $task->id,
            'user_id' => $task->user_id,
            'name' => $task->name,
            'description' => $task->description,
            'priority' => $task->priority,
            'status' => $task->status,
            'due_date' => $task->due_date,
            'version_number' => $nextVersion,
        ]);
    }
}


