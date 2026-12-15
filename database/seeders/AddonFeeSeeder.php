<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddonFeeSeeder extends Seeder
{
    /**
     * Seed default add-on fees as per the London Exam Centre specification:
     *
     * Mock Exam:
     *   GCSE / IGCSE  → £140 per subject
     *   AS-Level      → £160 per subject
     *   A-Level       → £310 per subject  (£160 + £150 extra as per spec)
     *
     * Practical Fee (science subjects — Biology, Chemistry, Physics):
     *   GCSE / IGCSE  → £499 per subject
     *   A-Level       → £899 per subject
     *   AQA A-Level Physics specifically → £1200 (handled via subject-level override)
     *
     * Uses updateOrInsert so running this multiple times is safe.
     */
    public function run(): void
    {
        $rows = [
            // ── Mock Exam ────────────────────────────────────────────────────
            [
                'addon_type'          => 'mock_exam',
                'qualification_group' => 'GCSE',
                'label'               => 'Mock Exam — GCSE',
                'fee'                 => 140.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'mock_exam',
                'qualification_group' => 'IGCSE',
                'label'               => 'Mock Exam — IGCSE',
                'fee'                 => 140.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'mock_exam',
                'qualification_group' => 'AS',
                'label'               => 'Mock Exam — AS Level',
                'fee'                 => 160.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'mock_exam',
                'qualification_group' => 'A-Level',
                'label'               => 'Mock Exam — A Level',
                'fee'                 => 310.00,
                'is_active'           => true,
            ],

            // ── Practical Fee ────────────────────────────────────────────────
            [
                'addon_type'          => 'practical_fee',
                'qualification_group' => 'GCSE',
                'label'               => 'Practical Fee — GCSE Science',
                'fee'                 => 499.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'practical_fee',
                'qualification_group' => 'IGCSE',
                'label'               => 'Practical Fee — IGCSE Science',
                'fee'                 => 499.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'practical_fee',
                'qualification_group' => 'A-Level',
                'label'               => 'Practical Fee — A Level Science',
                'fee'                 => 899.00,
                'is_active'           => true,
            ],
            // AQA A-Level Physics override — stored as its own row with a special group key
            [
                'addon_type'          => 'practical_fee',
                'qualification_group' => 'A-Level-AQA-Physics',
                'label'               => 'Practical Fee — AQA A Level Physics',
                'fee'                 => 1200.00,
                'is_active'           => true,
            ],

            // ── Predicted Grades & UCAS Reference ────────────────────────────
            // Doc 2 §3: "Offer for all subjects and all qualifications. Optional
            // checkbox, selected by candidate; add configured fee."
            // Fees are illustrative — admin can update via /admin/addon-fees.
            [
                'addon_type'          => 'predicted_grades',
                'qualification_group' => 'GCSE',
                'label'               => 'Predicted Grades & UCAS Reference — GCSE',
                'fee'                 => 50.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'predicted_grades',
                'qualification_group' => 'IGCSE',
                'label'               => 'Predicted Grades & UCAS Reference — IGCSE',
                'fee'                 => 50.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'predicted_grades',
                'qualification_group' => 'AS',
                'label'               => 'Predicted Grades & UCAS Reference — AS Level',
                'fee'                 => 50.00,
                'is_active'           => true,
            ],
            [
                'addon_type'          => 'predicted_grades',
                'qualification_group' => 'A-Level',
                'label'               => 'Predicted Grades & UCAS Reference — A Level',
                'fee'                 => 50.00,
                'is_active'           => true,
            ],
        ];

        foreach ($rows as $row) {
            DB::table('addon_fees')->updateOrInsert(
                // match on these two columns (the unique key)
                [
                    'addon_type'          => $row['addon_type'],
                    'qualification_group' => $row['qualification_group'],
                ],
                array_merge($row, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
