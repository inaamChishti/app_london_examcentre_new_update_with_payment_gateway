<?php
require __DIR__ . '/../../vendor/autoload.php';
$app=require __DIR__ . '/../../bootstrap/app.php'; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$db=Illuminate\Support\Facades\DB::connection();
echo "exam_bookings=" . $db->table('exam_bookings')->count() . "\n";
foreach($db->select("SELECT TABLE_NAME,COLUMN_NAME,COLUMN_DEFAULT,IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='candidate_invoices'") as $c) echo "{$c->COLUMN_NAME}|default=".var_export($c->COLUMN_DEFAULT,true)."|nullable={$c->IS_NULLABLE}\n";
$folder=__DIR__.'/../../legacy_database_export_20261221_105713_ad2e9a7e';
function sheetRows($f){$s=(new PhpOffice\PhpSpreadsheet\Reader\Xlsx())->load($f)->getActiveSheet();$r=$s->toArray(null,true,true,false);$h=array_shift($r);return array_map(fn($x)=>array_combine($h,$x),$r);}
$req=sheetRows($folder.'/student_requests.xlsx'); $ids=array_fill_keys(array_map(fn($r)=>(string)$r['id'],$req),true);
$details=sheetRows($folder.'/student_details.xlsx');$orphans=[];
foreach($details as $r) if($r['student_request_id']!==null && $r['student_request_id']!=='' && !isset($ids[(string)$r['student_request_id']])) $orphans[]=$r['id'].':'.$r['student_request_id'];
echo "student_details FK orphans=".count($orphans)." ".implode(',',$orphans)."\n";
