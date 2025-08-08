<?php

namespace App\Http\Controllers;

use App\Models\TaskShare;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTaskController extends Controller
{
    public function show(string $token): View
    {
        $share = TaskShare::query()
            ->with(['task' => fn ($q) => $q->with('user')])
            ->where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        return view('tasks.public', ['task' => $share->task]);
    }
}


