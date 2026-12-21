<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class LegacyExcelImportController extends Controller
{
    private string $folder;
    private array $files = [
        'student_requests' => 'student_requests.xlsx',
        'student_details' => 'student_details.xlsx',
        'candidate_and_uci_numbers' => 'candidate_and_uci_numbers.xlsx',
        'candidate_invoices' => 'candidate_invoices.xlsx',
        'payments' => 'payments.xlsx',
        'migrated_student_record' => 'migrated_student_record.xlsx',
        'referrals' => 'referrals.xlsx',
    ];

    public function __construct()
    {
        $this->folder = base_path('legacy_database_export_20261221_105713_ad2e9a7e');
    }

    public function index()
    {
        $report = $this->buildReport();
        $externalDependencies = $this->getExternalDependencies();
        return view('import.legacy-excel-import', compact('report', 'externalDependencies'));
    }

    private function readWorkbook(string $table): array
    {
        $file = $this->folder . DIRECTORY_SEPARATOR . $this->files[$table];
        if (!is_file($file)) throw new \RuntimeException('Missing Excel file: ' . $this->files[$table]);
        $spreadsheet = IOFactory::load($file);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
        $spreadsheet->disconnectWorksheets();
        if (count($rows) < 1 || empty($rows[0])) throw new \RuntimeException('The worksheet is empty: ' . $this->files[$table]);

        $headers = array_map(fn ($v) => trim((string) $v), $rows[0]);
        $records = [];
        foreach (array_slice($rows, 1) as $index => $values) {
            if (count(array_filter($values, fn ($v) => $v !== null && $v !== '')) === 0) continue;
            $values = array_pad(array_slice($values, 0, count($headers)), count($headers), null);
            $record = [];
            foreach ($headers as $i => $header) {
                $value = $values[$i] ?? null;
                $record[$header] = ($value === '') ? null : $value;
            }
            $record['_excel_row'] = $index + 2;
            $records[] = $record;
        }
        return [$headers, $records];
    }

    private function buildReport(): array
    {
        $report = [];
        foreach ($this->files as $table => $fileName) {
            try {
                [$headers, $records] = $this->readWorkbook($table);
                $dbColumns = Schema::getColumnListing($table);
                $unknown = array_values(array_diff($headers, $dbColumns));
                $missingRequired = DB::select(
                    "SELECT COLUMN_NAME FROM information_schema.COLUMNS
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                     AND IS_NULLABLE = 'NO' AND COLUMN_DEFAULT IS NULL
                     AND EXTRA NOT LIKE '%auto_increment%'",
                    [$table]
                );
                $missingRequired = array_values(array_intersect(
                    array_map(fn ($c) => $c->COLUMN_NAME, $missingRequired),
                    array_diff($dbColumns, $headers)
                ));
                $ids = array_values(array_filter(array_map(fn ($r) => $r['id'] ?? null, $records), fn ($v) => $v !== null && $v !== ''));
                $duplicateIds = count($ids) - count(array_unique(array_map('strval', $ids)));
                $existingIds = empty($ids) ? [] : DB::table($table)->whereIn('id', $ids)->pluck('id')->map(fn ($v) => (string) $v)->all();

                $foreignKeyIssues = [];
                $foreignKeys = DB::select(
                    "SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                     FROM information_schema.KEY_COLUMN_USAGE
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL",
                    [$table]
                );
                foreach ($foreignKeys as $fk) {
                    if (isset($this->files[$fk->REFERENCED_TABLE_NAME])) {
                        // A parent table in this import will be emptied, so validate only against its Excel rows.
                        [, $parentRows] = $this->readWorkbook($fk->REFERENCED_TABLE_NAME);
                        $parentValues = [];
                        foreach ($parentRows as $parentRow) {
                            if (isset($parentRow[$fk->REFERENCED_COLUMN_NAME])) $parentValues[] = (string) $parentRow[$fk->REFERENCED_COLUMN_NAME];
                        }
                    } else {
                        $parentValues = DB::table($fk->REFERENCED_TABLE_NAME)->pluck($fk->REFERENCED_COLUMN_NAME)->map(fn ($v) => (string) $v)->all();
                    }
                    $lookup = array_fill_keys($parentValues, true);
                    foreach ($records as $record) {
                        $value = $record[$fk->COLUMN_NAME] ?? null;
                        if ($value !== null && $value !== '' && !isset($lookup[(string) $value])) $foreignKeyIssues[] = $fk->COLUMN_NAME . '=' . $value;
                    }
                }

                $referenceWarnings = [];
                if ($table === 'candidate_invoices') {
                    [, $requestRows] = $this->readWorkbook('student_requests');
                    $requestIds = array_map(fn ($row) => (string) ($row['id'] ?? ''), $requestRows);
                    $lookup = array_fill_keys($requestIds, true);
                    foreach ($records as $record) {
                        $requestId = $record['request_id'] ?? null;
                        if ($requestId !== null && $requestId !== '' && !isset($lookup[(string) $requestId])) $referenceWarnings[] = 'invoice #' . ($record['id'] ?? '?') . ' → request #' . $requestId;
                    }
                }

                $report[$table] = [
                    'file' => $fileName, 'rows' => count($records), 'columns' => count($headers),
                    'existing' => count($existingIds), 'new' => count($records) - count($existingIds),
                    'unknown_columns' => $unknown, 'missing_required' => $missingRequired,
                    'duplicate_ids' => $duplicateIds, 'foreign_key_issues' => $foreignKeyIssues,
                    'reference_warnings' => $referenceWarnings,
                    'status' => (empty($unknown) && empty($missingRequired) && $duplicateIds === 0 && empty($foreignKeyIssues)) ? 'Ready' : 'Needs attention',
                    'error' => null,
                ];
            } catch (Throwable $e) {
                $report[$table] = [
                    'file' => $fileName, 'rows' => 0, 'columns' => 0, 'existing' => 0, 'new' => 0,
                    'unknown_columns' => [], 'missing_required' => [], 'duplicate_ids' => 0,
                    'foreign_key_issues' => [], 'reference_warnings' => [], 'status' => 'Error', 'error' => $e->getMessage(),
                ];
            }
        }
        return $report;
    }

    private function getExternalDependencies(): array
    {
        $targets = array_keys($this->files);
        $marks = implode(',', array_fill(0, count($targets), '?'));
        $fks = DB::select(
            "SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IN ($marks)
             AND TABLE_NAME NOT IN ($marks) ORDER BY TABLE_NAME",
            array_merge($targets, $targets)
        );
        $out = [];
        foreach ($fks as $fk) {
            $refs = DB::table($fk->TABLE_NAME)->whereNotNull($fk->COLUMN_NAME)->pluck($fk->COLUMN_NAME)->map(fn ($v) => (string) $v)->all();
            [, $parentRows] = $this->readWorkbook($fk->REFERENCED_TABLE_NAME);
            $sourceIds = [];
            foreach ($parentRows as $row) {
                if (isset($row[$fk->REFERENCED_COLUMN_NAME]) && $row[$fk->REFERENCED_COLUMN_NAME] !== '') $sourceIds[] = (string) $row[$fk->REFERENCED_COLUMN_NAME];
            }
            $lookup = array_fill_keys($sourceIds, true);
            $missing = array_values(array_unique(array_filter($refs, fn ($v) => !isset($lookup[$v]))));
            $out[] = [
                'child_table' => $fk->TABLE_NAME, 'child_column' => $fk->COLUMN_NAME,
                'parent_table' => $fk->REFERENCED_TABLE_NAME, 'references' => count($refs), 'missing' => $missing,
            ];
        }
        return $out;
    }

    public function import(Request $request)
    {
        $request->validate(['mode' => 'required|in:replace', 'confirm_import' => 'accepted']);
        $report = $this->buildReport();
        foreach ($report as $table => $item) {
            if ($item['status'] !== 'Ready') return back()->withErrors(['import' => "Import stopped: {$table} is not ready. Resolve validation first."]);
        }

        try {
            $dependencies = $this->getExternalDependencies();
            foreach ($dependencies as $dep) {
                if (count($dep['missing']) > 0) {
                    $missing = implode(', ', array_slice($dep['missing'], 0, 20));
                    return back()->withErrors(['import' => "{$dep['child_table']}.{$dep['child_column']} references {$dep['parent_table']} IDs absent from Excel ({$missing}). Replacement blocked; no data changed."]);
                }
            }

            $order = ['student_requests','student_details','candidate_and_uci_numbers','candidate_invoices','payments','migrated_student_record','referrals'];
            $deleteOrder = array_reverse($order);
            $summary = [];

            DB::transaction(function () use ($order, $deleteOrder, &$summary) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
                try {
                    foreach ($deleteOrder as $table) DB::table($table)->delete();

                    foreach ($order as $table) {
                        [$headers, $records] = $this->readWorkbook($table);
                        $columns = array_values(array_intersect($headers, Schema::getColumnListing($table)));
                        $rows = [];
                        foreach ($records as $record) {
                            unset($record['_excel_row']);
                            $row = [];
                            foreach ($columns as $column) $row[$column] = $record[$column] ?? null;
                            $rows[] = $row;
                        }
                        foreach (array_chunk($rows, 100) as $chunk) DB::table($table)->insert($chunk);
                        $summary[$table] = ['sheet_rows' => count($rows), 'inserted' => count($rows), 'updated' => 0, 'skipped' => 0];
                    }
                } finally {
                    DB::statement('SET FOREIGN_KEY_CHECKS=1');
                }
            }, 3);

            foreach ($order as $table) {
                $next = ((int) DB::table($table)->max('id')) + 1;
                DB::statement("ALTER TABLE \`{$table}\` AUTO_INCREMENT = {$next}");
            }
        } catch (Throwable $e) {
            try { DB::statement('SET FOREIGN_KEY_CHECKS=1'); } catch (Throwable $ignored) {}
            report($e);
            return back()->withErrors(['import' => 'Replacement failed. Database transaction rolled back where supported. ' . $e->getMessage()]);
        }

        return redirect()->route('legacy-excel-import.index')->with('import_summary', $summary);
    }
}
