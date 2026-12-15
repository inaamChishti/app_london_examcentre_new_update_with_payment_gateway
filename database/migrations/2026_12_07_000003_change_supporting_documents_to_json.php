<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Convert existing single-path string to a JSON array in both tables
        // so multiple supporting documents can be stored.
        foreach (['student_requests', 'student_details'] as $table) {
            // Migrate existing string values to JSON arrays before changing type
            DB::table($table)
                ->whereNotNull('supporting_documents_path')
                ->where('supporting_documents_path', '!=', '')
                ->lazyById()
                ->each(function ($row) use ($table) {
                    $existing = $row->supporting_documents_path;
                    // Already JSON? skip
                    $decoded = json_decode($existing, true);
                    if (!is_array($decoded)) {
                        DB::table($table)->where('id', $row->id)->update([
                            'supporting_documents_path' => json_encode([$existing]),
                        ]);
                    }
                });

            Schema::table($table, function (Blueprint $table) {
                $table->text('supporting_documents_path')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Revert JSON arrays back to single strings (first element only)
        foreach (['student_requests', 'student_details'] as $table) {
            DB::table($table)
                ->whereNotNull('supporting_documents_path')
                ->lazyById()
                ->each(function ($row) use ($table) {
                    $decoded = json_decode($row->supporting_documents_path, true);
                    if (is_array($decoded)) {
                        DB::table($table)->where('id', $row->id)->update([
                            'supporting_documents_path' => $decoded[0] ?? null,
                        ]);
                    }
                });
        }
    }
};
