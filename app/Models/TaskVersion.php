<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'name',
        'description',
        'priority',
        'status',
        'due_date',
        'version_number',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}


