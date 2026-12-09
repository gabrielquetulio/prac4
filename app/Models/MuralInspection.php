<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MuralInspection extends Model
{
    public const SITE_TYPES = ['Park', 'School', 'Public Market', 'Community Center'];
    public const CONDITIONS = ['Good', 'Faded', 'Peeling', 'Damaged'];
    public const PRIORITIES = ['Routine', 'Scheduled', 'Urgent'];

    // user_id is NOT fillable: it is assigned on the server through the
    // authenticated user's relationship (see controller store()).
    protected $fillable = [
        'mural_code', 'mural_name', 'site_type', 'inspection_date', 'condition',
        'affected_area_percent', 'inspection_notes', 'follow_up_priority',
    ];

    protected $casts = ['inspection_date' => 'date'];

    // A mural inspection belongs to a user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Follow-up priority rules. Evaluated in order; the FIRST match wins:
     *   1. Urgent    -> condition is Damaged OR affected area >= 50
     *   2. Scheduled -> condition is Peeling OR affected area >= 20
     *   3. Routine   -> everything else
     */
    public static function calculatePriority(string $condition, int $affectedArea): string
    {
        if ($condition === 'Damaged' || $affectedArea >= 50) {
            return 'Urgent';
        }
        if ($condition === 'Peeling' || $affectedArea >= 20) {
            return 'Scheduled';
        }
        return 'Routine';
    }

    /**
     * Shared report filter. Used by the on-screen report, the PDF export and
     * the Excel export so all three contain the same records.
     * Filters combine (AND); newest inspection date first.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['site_type'] ?? null, fn ($q, $v) => $q->where('site_type', $v))
            ->when($filters['priority'] ?? null, fn ($q, $v) => $q->where('follow_up_priority', $v))
            ->when($filters['mural_code'] ?? null, fn ($q, $v) => $q->where('mural_code', $v))
            ->orderByDesc('inspection_date')
            ->orderBy('mural_code');
    }
}