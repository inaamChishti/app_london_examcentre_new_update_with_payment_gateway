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

        // ── IGCSE (must come before GCSE check) ───────────────────────────────
        if (str_contains($q, 'igcse') || str_contains($q, 'international gcse')) {
            return 'IGCSE';
        }
        // ── GCSE — exact variants only ────────────────────────────────────────
        if (str_contains($q, 'gcse')) {
            return 'GCSE';
        }
        // ── AS Level — all variants, NOT "GCE AS & A Level" ─────────────────
        if (
            $q === 'as' ||
            str_starts_with($q, 'as level') ||
            str_starts_with($q, 'as-level')
        ) {
            return 'AS';
        }
        // ── A-Level — only direct variants ───────────────────────────────────
        if (
            str_starts_with($q, 'a level') ||
            str_starts_with($q, 'a-level')
        ) {
            return 'A-Level';
        }
        // ── FSMQ — Free Standing Maths Qualification → AS equivalent ─────────
        if ($q === 'fsmq') {
            return 'AS';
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

    // ── Convenience: keyed lookup for all active predicted grades fees ───────
    // Returns ['GCSE' => 50.00, 'IGCSE' => 50.00, 'AS' => 50.00, 'A-Level' => 50.00]
    public static function predictedGradesFeeMap(): array
    {
        return static::where('addon_type', 'predicted_grades')
            ->where('is_active', true)
            ->pluck('fee', 'qualification_group')
            ->toArray();
    }

    // ── Convenience: keyed lookup for all active practical fees ───────────────
    // Returns [
    //   'GCSE'                 => 499.00,
    //   'IGCSE'                => 499.00,
    //   'A-Level'              => 899.00,
    //   'A-Level-AQA-Physics'  => 1200.00,
    // ]
    public static function practicalFeeMap(): array
    {
        return static::where('addon_type', 'practical_fee')
            ->where('is_active', true)
            ->pluck('fee', 'qualification_group')
            ->toArray();
    }

    // ── Resolve practical fee for a given qualification + board + subject ─────
    // AQA A-Level Physics gets its own override row; everything else uses the
    // standard GCSE / IGCSE / A-Level rate.
    public static function practicalFeeFor(string $qualification, string $board, string $subjectName, array $feeMap): ?float
    {
        $group = static::groupFor($qualification);

        // AQA A-Level Physics override
        if (
            $group === 'A-Level' &&
            strtolower(trim($board)) === 'aqa' &&
            stripos($subjectName, 'physics') !== false
        ) {
            return isset($feeMap['A-Level-AQA-Physics']) ? (float) $feeMap['A-Level-AQA-Physics'] : null;
        }

        return isset($feeMap[$group]) ? (float) $feeMap[$group] : null;
    }

    // ── Check if a subject is eligible for Practical Endorsement ─────────────
    // Only Bio, Chem, Physics at GCSE / IGCSE / A-Level (not AS per spec).
    public static function isPracticalEligible(string $qualification, string $subjectName): bool
    {
        $group = static::groupFor($qualification);

        // Only GCSE, IGCSE, A-Level (spec does not mention AS for practical)
        if (!in_array($group, ['GCSE', 'IGCSE', 'A-Level'], true)) {
            return false;
        }

        $s = strtolower(trim($subjectName));
        return str_contains($s, 'biology')   ||
               str_contains($s, 'chemistry') ||
               str_contains($s, 'physics');
    }
}
