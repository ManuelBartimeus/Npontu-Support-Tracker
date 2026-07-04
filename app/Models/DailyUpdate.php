<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DailyUpdate extends Model
{
    use HasFactory;

    public $timestamps = false; // only has created_at

    protected $fillable = [
        'activity_id',
        'updated_by',
        'status',
        'remark',
        'update_date',
    ];

    protected function casts(): array
    {
        return [
            'update_date' => 'date',
            'created_at'  => 'datetime',
        ];
    }

    // ─── Status Helpers ──────────────────────────────────────────────────────────

    public function isDone(): bool
    {
        return $this->status === 'done';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'done'    => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
            default   => 'bg-gray-100 text-gray-600 border-gray-200',
        };
    }

    public function getStatusLabel(): string
    {
        return ucfirst($this->status);
    }

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────────

    public function scopeForDate($query, $date)
    {
        return $query->where('update_date', $date);
    }

    public function scopeToday($query)
    {
        return $query->where('update_date', today());
    }

    public function scopeDone($query)
    {
        return $query->where('status', 'done');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('updated_by', $userId);
    }
}
