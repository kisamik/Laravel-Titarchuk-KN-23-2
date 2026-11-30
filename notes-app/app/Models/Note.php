<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    /** @use HasFactory<\Database\Factories\NoteFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'deadline' => 'date',
        'is_pinned' => 'boolean',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Пошук за назвою або текстом. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn ($q) => $q->where(fn ($q) => $q
            ->where('title', 'like', "%{$term}%")
            ->orWhere('content', 'like', "%{$term}%")));
    }

    public function isOverdue(): bool
    {
        return $this->deadline !== null && $this->deadline->isPast() && ! $this->deadline->isToday();
    }

    public function priorityLabel(): string
    {
        return config('notes.priorities')[$this->priority] ?? $this->priority;
    }
}
