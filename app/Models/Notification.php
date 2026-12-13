<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasUuid;
use Database\Factories\NotificationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;
    use HasUuid;

    protected $guarded = [];

    protected $casts = [
        'viewed' => 'boolean',
        'viewed_at' => 'datetime',
    ];

    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function assignedFrom(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_from_user_id');
    }

    public function scopeForUser(Builder $query, string $userId): Builder
    {
        return $query->where('assigned_to_user_id', $userId);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('viewed', false)->orWhereNull('viewed');
        });
    }

    public function getSeverityAttribute(): string
    {
        $title = strtolower((string) $this->title);

        if (str_contains($title, 'code 9') || str_contains($title, 'critical')) {
            return 'critical';
        }

        if (str_contains($title, 'code 7') || str_contains($title, 'pest risk alert') || str_contains($title, 'immediate action')) {
            return 'warning';
        }

        return 'info';
    }
}
