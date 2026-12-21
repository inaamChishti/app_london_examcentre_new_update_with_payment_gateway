<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class LegacyExcelImportController extends Controller
{
    private array $tables = [
        'student_requests' => 'student_requests.xlsx',
        'student_details' => 'student_details.xlsx',
        'candidate_and_uci_numbers' => 'candidate_and_uci_numbers.xlsx',
        'candidate_invoices' => 'candidate_invoices.xlsx',
        'payments' => 'payments.xlsx',
        'migrated_student_record' => 'migrated_student_record.xlsx',
        'referrals' => 'referrals.xlsx',
    ];

    public function index()
    {
        return view('import.legacy-excel-import', [
            'tables' => $this->tables,
        ]);
    }

    public function upload(Request $request, string $table)
    {
        abort_unless(array_key_exists($table, $this->tables), 404);

        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('excel_file')->getRealPath());
            $sheetRows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
            $spreadsheet->disconnectWorksheets();

            if (count($sheetRows) < 2 || empty($sheetRows[0])) {
                throw new \RuntimeException('Excel file has no header or data rows.');
            }

            $headers = array_map(fn ($value) => trim((string) $value), $sheetRows[0]);
            if (count($headers) !== count(array_unique($headers)) || in_array('', $headers, true)) {
                throw new \RuntimeException('Excel headers are blank or duplicated.');
            }

            $dbColumns = Schema::getColumnListing($table);
            $unknownColumns = array_values(array_diff($headers, $dbColumns));
            if ($unknownColumns) {
                throw new \RuntimeException('Unknown columns: ' . implode(', ', $unknownColumns));
            }

            if (!in_array('id', $headers, true)) {
                throw new \RuntimeException('The Excel file must contain the original id column.');
            }

            $missingRequired = DB::select(
                "SELECT COLUMN_NAME FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                 AND IS_NULLABLE = 'NO' AND COLUMN_DEFAULT IS NULL
                 AND EXTRA NOT LIKE '%auto_increment%'",
                [$table]
            );
            $requiredNames = array_map(fn ($column) => $column->COLUMN_NAME, $missingRequired);
            $missing = array_values(array_diff($requiredNames, $headers));
            if ($missing) {
                throw new \RuntimeException('Missing required columns: ' . implode(', ', $missing));
            }

            $records = [];
            foreach (array_slice($sheetRows, 1) as $index => $values) {
                if (count(array_filter($values, fn ($value) => $value !== null && $value !== '')) === 0) {
                    continue;
                }

                $values = array_pad(array_slice($values, 0, count($headers)), count($headers), null);
                $record = [];
                foreach ($headers as $position => $header) {
                    $value = $values[$position] ?? null;
                    $record[$header] = $value === '' ? null : $value;
                }
                $record['_excel_row'] = $index + 2;
                $records[] = $record;
            }

            if (!$records) {
                throw new \RuntimeException('No data rows were found in the selected Excel file.');
            }

            $ids = array_map(fn ($row) => (string) ($row['id'] ?? ''), $records);
            if (in_array('', $ids, true)) {
                throw new \RuntimeException('Every imported row must have an id.');
            }
            if (count($ids) !== count(array_unique($ids))) {
                throw new \RuntimeException('Duplicate IDs found in the selected Excel file.');
            }

            // Validate every outgoing foreign key against the currently restored parent table.
            $foreignKeys = DB::select(
                "SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                 FROM information_schema.KEY_COLUMN_USAGE
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                 AND REFERENCED_TABLE_NAME IS NOT NULL",
                [$table]
            );

            foreach ($foreignKeys as $foreignKey) {
                $values = array_values(array_unique(array_filter(
                    array_map(fn ($row) => $row[$foreignKey->COLUMN_NAME] ?? null, $records),
                    fn ($value) => $value !== null && $value !== ''
                )));
                if (!$values) {
                    continue;
                }

                if ($foreignKey->REFERENCED_TABLE_NAME === $table) {
                    $parentValues = array_map(fn ($row) => (string) ($row[$foreignKey->REFERENCED_COLUMN_NAME] ?? ''), $records);
                } else {
                    $parentValues = DB::table($foreignKey->REFERENCED_TABLE_NAME)
                        ->whereIn($foreignKey->REFERENCED_COLUMN_NAME, $values)
                        ->pluck($foreignKey->REFERENCED_COLUMN_NAME)
                        ->map(fn ($value) => (string) $value)
                        ->all();
                }

                $available = array_fill_keys($parentValues, true);
                $missingValues = array_values(array_filter(
                    $values,
                    fn ($value) => !isset($available[(string) $value])
                ));
                if ($missingValues) {
                    throw new \RuntimeException(
                        $foreignKey->COLUMN_NAME . ' contains IDs not currently available in ' .
                        $foreignKey->REFERENCED_TABLE_NAME . ': ' . implode(', ', array_slice($missingValues, 0, 15)) .
                        '. Upload the parent table first.'
                    );
                }
            }

            $columns = array_values(array_intersect($headers, $dbColumns));
            $rows = [];
            foreach ($records as $record) {
                $row = [];
                foreach ($columns as $column) {
                    $row[$column] = $record[$column] ?? null;
                }
                $rows[] = $row;
            }

            // Only the selected table is replaced. FK constraints remain enabled.
            DB::transaction(function () use ($table, $rows) {
                DB::table($table)->delete();
                foreach (array_chunk($rows, 100) as $chunk) {
                    DB::table($table)->insert($chunk);
                }
            }, 3);

            return redirect()->route('legacy-excel-import.index')->with('single_import_summary', [
                'table' => $table,
                'file' => $request->file('excel_file')->getClientOriginalName(),
                'rows' => count($rows),
                'message' => 'Uploaded successfully. Only this table was replaced.',
            ]);
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors([
                'single_import' => 'Upload failed for ' . $table . ': ' . $exception->getMessage(),
            ]);
        }
    }
}
