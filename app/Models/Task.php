<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    //
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'description',
        'category',
        'due_date',
        'due_time',
        'priority',
        'status',
    ];

    // a task belongs to one user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
