<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'priority',
        'created_by',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    // ─── Priority Label & Color Helpers ──────────────────────────────────────────

    public function getPriorityColorClass(): string
    {
        return match ($this->priority) {
            'critical' => 'bg-red-100 text-red-700 border-red-200',
            'high'     => 'bg-orange-100 text-orange-700 border-orange-200',
            'medium'   => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'low'      => 'bg-green-100 text-green-700 border-green-200',
            default    => 'bg-gray-100 text-gray-700 border-gray-200',
        };
    }

    public function getPriorityLabel(): string
    {
        return ucfirst($this->priority);
    }

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dailyUpdates()
    {
        return $this->hasMany(DailyUpdate::class);
    }

    /**
     * Get today's update for a specific user.
     */
    public function todayUpdateForUser(int $userId): ?DailyUpdate
    {
        return $this->dailyUpdates()
            ->where('updated_by', $userId)
            ->where('update_date', today())
            ->first();
    }

    /**
     * Get the latest update for any user on a given date.
     */
    public function latestUpdateForDate(string $date): ?DailyUpdate
    {
        return $this->dailyUpdates()
            ->where('update_date', $date)
            ->latest('created_at')
            ->first();
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
