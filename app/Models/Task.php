<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'description',
        'due date',
        'priority',
        'category',
        'state',
    ];

    protected function casts(): array
    {
        return [
            'due date' => 'date',
        ];
    }
}