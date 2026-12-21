<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$tables = ['student_requests','student_details','payments','candidate_and_uci_numbers','candidate_invoices','migrated_student_record','referrals'];
foreach ($tables as $table) {
    echo "\nTABLE {$table} rows=" . Illuminate\Support\Facades\DB::table($table)->count() . "\n";
    foreach (Illuminate\Support\Facades\DB::select("SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION", [$table]) as $c) {
        echo "{$c->COLUMN_NAME}|{$c->COLUMN_TYPE}|{$c->IS_NULLABLE}|{$c->COLUMN_KEY}\n";
    }
}
echo "\nFOREIGN KEYS\n";
foreach (Illuminate\Support\Facades\DB::select("SELECT TABLE_NAME,COLUMN_NAME,REFERENCED_TABLE_NAME,REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL") as $f) {
 echo "{$f->TABLE_NAME}.{$f->COLUMN_NAME}->{$f->REFERENCED_TABLE_NAME}.{$f->REFERENCED_COLUMN_NAME}\n";
}