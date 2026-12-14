<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['reference', 'requester_id', 'assigned_agent_id', 'category_id', 'title', 'description', 'priority', 'status', 'due_at', 'resolved_at', 'closed_at'])]
class Ticket extends Model
{
    use HasFactory;

    public const STATUSES = [
        'open' => 'Ouvert',
        'in_progress' => 'En cours',
        'pending' => 'En attente',
        'resolved' => 'Résolu',
        'closed' => 'Clos',
    ];

    public const PRIORITIES = [
        'low' => 'Faible',
        'medium' => 'Moyenne',
        'urgent' => 'Urgente',
    ];

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket): void {
            $ticket->reference ??= 'DF-'.strtoupper(Str::random(8));
        });
    }

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function publicComments(): HasMany
    {
        return $this->comments()->where('is_internal', false);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusLog::class);
    }

    public function isOverdue(): bool
    {
        return $this->due_at !== null && $this->due_at->isPast() && ! in_array($this->status, ['resolved', 'closed'], true);
    }
}
