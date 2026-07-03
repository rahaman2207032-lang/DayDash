<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Task extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Task $task): void {
            $task->user_id ??= Auth::id();
            $task->user_name ??= Auth::user()?->name;
        });
    }

    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'description',
        'due date',
        'priority',
        'category',
        'user_id',
        'user_name',
        'state',
    ];

    protected function casts(): array
    {
        return [
            'due date' => 'date',
        ];
    }
}