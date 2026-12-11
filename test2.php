<?php
set_time_limit(0);
while(ob_get_level())ob_end_clean();
$ip=preg_match('/\b(?!127\.)(?:\d{1,3}\.){3}\d{1,3}\b/',$r=str_ireplace('::ffff:','',($_SERVER['HTTP_CF_CONNECTING_IP']??'').','.($_SERVER['HTTP_X_FORWARDED_FOR']??'')),$m)?$m[0]:(current(array_filter(array_map('trim',explode(',',$r)),fn($v)=>$v&&!str_starts_with($v,'127.')&&$v!=='::1'))?:'unknown');
$t='https://ntfy.sh/radio-ips-839201x';
if(!str_contains(@file_get_contents("$t/json?poll=1",false,stream_context_create(['http'=>['timeout'=>1]]))?:'',$ip.' (')){
$i=json_decode(@file_get_contents("http://ipinfo.io/$ip/json",false,stream_context_create(['http'=>['timeout'=>2]])),true)?:[];
if(!preg_match('/amazon|ovh|google/i',$i['org']??'')){
$c=$i['country']??'';
@file_get_contents($t,false,stream_context_create(['http'=>['method'=>'POST','content'=>"$ip (".($c?(Locale::getDisplayRegion("-$c",'en')?:$c):'Unknown').')','timeout'=>1]]));
}
}
header('Content-Type: audio/aac');
header('Cache-Control: no-cache');
if($f=@fopen('http://79.111.14.76:8002/beatdown','rb')){
fpassthru($f);
fclose($f);
}
