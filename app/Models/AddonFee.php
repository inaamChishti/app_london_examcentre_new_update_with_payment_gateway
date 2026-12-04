<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddonFee extends Model
{
    protected $fillable = [
        'addon_type',
        'qualification_group',
        'label',
        'fee',
        'is_active',
    ];

    protected $casts = [
        'fee'       => 'float',
        'is_active' => 'boolean',
    ];

    // ── Qualification group mapping ───────────────────────────────────────────
    // Maps the raw qualification string from offered_subjects.qualification
    // to one of the four fee groups: GCSE | IGCSE | AS | A-Level
    public static function groupFor(string $qualification): string
    {
        $q = strtolower(trim($qualification));

        if (str_contains($q, 'igcse') || str_contains($q, 'international gcse')) {
            return 'IGCSE';
        }
        if (str_contains($q, 'gcse')) {
            return 'GCSE';
        }
        if (str_contains($q, 'as level') || str_contains($q, 'as-level') || $q === 'as') {
            return 'AS';
        }
        if (str_contains($q, 'a level') || str_contains($q, 'a-level') || $q === 'a2') {
            return 'A-Level';
        }

        // Fallback — return original so caller can decide
        return $qualification;
    }

    // ── Convenience: keyed lookup for all active mock exam fees ───────────────
    // Returns ['GCSE' => 140.00, 'IGCSE' => 140.00, 'AS' => 160.00, 'A-Level' => 310.00]
    public static function mockExamFeeMap(): array
    {
        return static::where('addon_type', 'mock_exam')
            ->where('is_active', true)
            ->pluck('fee', 'qualification_group')
            ->toArray();
    }
}
