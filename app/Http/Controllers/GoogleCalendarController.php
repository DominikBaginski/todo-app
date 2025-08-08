<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\GoogleCalendar\Event;

class GoogleCalendarController extends Controller
{
    public function attach(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        if ($task->google_event_id) {
            return back()->with('status', 'Już przypięte do Google Calendar');
        }

        $start = $task->due_date->copy();
        $end = $task->due_date->copy()->addDay(); // all-day event uses exclusive end date

        $event = Event::create([
            'name' => $task->name,
            'description' => (string) $task->description,
            'startDate' => $start,
            'endDate' => $end,
        ]);

        $task->update(['google_event_id' => $event->id]);

        return back()->with('status', 'Dodano do Google Calendar');
    }

    public function detach(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        if (!$task->google_event_id) {
            return back();
        }

        $event = Event::find($task->google_event_id);
        if ($event) {
            $event->delete();
        }

        $task->update(['google_event_id' => null]);

        return back()->with('status', 'Usunięto z Google Calendar');
    }

    protected function authorizeTask(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }
}


