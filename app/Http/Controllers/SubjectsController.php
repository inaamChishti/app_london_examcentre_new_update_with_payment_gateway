<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SubjectsController extends Controller
{
    /**
     * Run only the four specified pending migrations.
     *
     * GET /run-pending-migrations
     */
    public function runPendingMigrations()
    {
       $migrations = [
    '2026_12_07_000001_add_result_sheet_to_student_tables',
    '2026_12_07_000002_add_predicted_grades_addons_to_student_tables',
    '2026_12_07_000003_change_supporting_documents_to_json',
];

        $results = [];

        foreach ($migrations as $migration) {
            try {
                $exitCode = Artisan::call('migrate', [
                    '--path'  => 'database/migrations/' . $migration . '.php',
                    '--force' => true,
                ]);

                $output = Artisan::output();

                $results[] = [
                    'migration' => $migration,
                    'status'    => $exitCode === 0 ? 'success' : 'error',
                    'output'    => trim($output),
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'migration' => $migration,
                    'status'    => 'exception',
                    'output'    => $e->getMessage(),
                ];
            }
        }

        // Build a simple HTML response so it's easy to read in the browser
        $rows = '';
        foreach ($results as $result) {
            $colour = match ($result['status']) {
                'success'   => '#d4edda',
                'error'     => '#f8d7da',
                default     => '#fff3cd',
            };
            $icon = match ($result['status']) {
                'success'   => '✅',
                'error'     => '❌',
                default     => '⚠️',
            };
            $rows .= "
                <tr style='background:{$colour};'>
                    <td style='padding:12px 16px;font-family:monospace;font-size:13px;'>{$icon} {$result['migration']}</td>
                    <td style='padding:12px 16px;font-size:13px;'>{$result['status']}</td>
                    <td style='padding:12px 16px;font-size:12px;color:#555;'>" . htmlspecialchars($result['output']) . "</td>
                </tr>";
        }

        return response("
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='utf-8'>
                <title>Migration Runner</title>
                <style>
                    body { font-family: sans-serif; padding: 32px; background: #f5f7fa; }
                    h2   { color: #1e2a3a; margin-bottom: 20px; }
                    table{ border-collapse: collapse; width: 100%; background: #fff;
                           border-radius: 8px; overflow: hidden;
                           box-shadow: 0 2px 10px rgba(0,0,0,.08); }
                    th   { background: #1e2a3a; color: #fff; padding: 13px 16px;
                           text-align: left; font-size: 13px; }
                    td   { border-bottom: 1px solid #e8eaf0; vertical-align: top; }
                    tr:last-child td { border-bottom: none; }
                </style>
            </head>
            <body>
                <h2>🗄️ Migration Runner — Results</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Migration File</th>
                            <th>Status</th>
                            <th>Output</th>
                        </tr>
                    </thead>
                    <tbody>{$rows}</tbody>
                </table>
            </body>
            </html>
        ", 200)->header('Content-Type', 'text/html');
    }
}
