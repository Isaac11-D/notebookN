<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'due_at',
        'notified_emails',
        'priority',
        'status'
    ];

    protected $casts = [
        'due_at' => 'datetime'
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Comments (si existe este modelo)
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Método para determinar prioridad
    public function getPriorityLabel()
    {
        $now = now();
        $dueAt = $this->due_at;

        if ($dueAt->isPast()) {
            return 'Tardío';
        } elseif ($dueAt->isToday()) {
            return 'Urgente';
        } elseif ($dueAt->diffInDays($now) <= 2) {
            return 'Importante';
        } else {
            return 'Normal';
        }
    }
}
