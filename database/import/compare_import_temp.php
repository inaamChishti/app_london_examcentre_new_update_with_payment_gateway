<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$folder = __DIR__ . '/../../legacy_database_export_20261221_105713_ad2e9a7e';
$map = ['student_details'=>'student_details.xlsx','student_requests'=>'student_requests.xlsx','payments'=>'payments.xlsx','candidate_and_uci_numbers'=>'candidate_and_uci_numbers.xlsx','candidate_invoices'=>'candidate_invoices.xlsx','migrated_student_record'=>'migrated_student_record.xlsx','referrals'=>'referrals.xlsx'];
foreach ($map as $table=>$file) {
 $sheet=(new PhpOffice\PhpSpreadsheet\Reader\Xlsx())->load($folder.'/'.$file)->getActiveSheet();
 $rows=$sheet->toArray(null,true,true,false); $headers=array_shift($rows); $ids=[]; $overlap=0; $diff=0; $same=0;
 foreach($rows as $row) {
  $data=array_combine($headers,$row); $id=$data['id']??null; if($id===null||$id==='') continue; $ids[]=(string)$id;
  $existing=Illuminate\Support\Facades\DB::table($table)->where('id',$id)->first();
  if($existing){$overlap++; $different=[]; foreach($data as $k=>$v){ if(!property_exists($existing,$k)) continue; $a=$existing->$k; if($v instanceof DateTimeInterface) $v=$v->format('Y-m-d H:i:s'); if($a===null && ($v===null||$v==='')) continue; if((string)$a!==(string)$v) $different[]=$k; } if($different){$diff++;}else{$same++;}}
 }
 echo "$table excel=".count($rows)." unique_ids=".count(array_unique($ids))." existing_id_overlap=$overlap identical=$same different=$diff\n";
}
