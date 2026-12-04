<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddonFeeSeeder extends Seeder
{
    /**
     * Seed default mock exam fees as per the London Exam Centre specification:
     *   GCSE / IGCSE  → £140 per subject
     *   AS-Level      → £160 per subject
     *   A-Level       → £310 per subject  (£160 + £150 extra as per spec)
     *
     * Uses updateOrInsert so running this multiple times is safe.
     */
    public function run(): void
    {
        $rows = [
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
