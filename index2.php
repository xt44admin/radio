<?php
$ip=preg_match('/\b(?:\d{1,3}\.){3}\d{1,3}\b/',$r=str_ireplace('::ffff:','',($_SERVER['HTTP_CF_CONNECTING_IP']??'').','.($_SERVER['HTTP_X_FORWARDED_FOR']??'')),$m)?$m[0]:current(array_filter(array_map('trim',explode(',',$r))));
$t='https://ntfy.sh/radio-ips-839201x';
if(!str_contains(@file_get_contents("$t/json?poll=1",false,stream_context_create(['http'=>['timeout'=>1]]))?:'',$ip.' (')){
$i=json_decode(@file_get_contents("http://ipinfo.io/$ip/json",false,stream_context_create(['http'=>['timeout'=>2]])),true)?:[];
if(!preg_match('/amazon|ovh|google/i',$i['org']??'')){
$c=$i['country']??'';
@file_get_contents($t,false,stream_context_create(['http'=>['method'=>'POST','content'=>"$ip (".($c?(Locale::getDisplayRegion("-$c",'en')?:$c):'Unknown').')','timeout'=>1]]));
}
}
@set_time_limit(0);
@ini_set('max_execution_time',0);
@ini_set('zlib.output_compression','Off');
while(ob_get_level())ob_end_clean();
$files=glob(__DIR__.'/*.mp3');
if(!$files){http_response_code(404);exit('No MP3 files found.');}
sort($files);
$bps=12000;
$pl=[];
$tot=0;
foreach($files as $f){
if(($sz=filesize($f))>0){$pl[]=[$f,$sz];$tot+=$sz;}
}
$dur=max(1,(int)($tot/$bps));
function shuf($l,$s){
mt_srand($s);
for($i=count($l)-1;$i>0;$i--){
$j=mt_rand(0,$i);
[$l[$i],$l[$j]]=[$l[$j],$l[$i]];
}
return $l;
}
$buf=3;
$lt=max(0,time()-$buf);
$cyc=(int)($lt/$dur);
$off=($lt%$dur)*$bps;
$ord=shuf($pl,$cyc);
$ti=0;
$acc=0;
foreach($ord as $k=>$v){
if($acc+$v[1]>$off){$ti=$k;break;}
$acc+=$v[1];
}
$toff=$off-$acc;
$fp=fopen($ord[$ti][0],'rb');
fseek($fp,$toff);
$ss=fread($fp,4096);
$sp=0;
for($i=0,$len=strlen($ss)-1;$i<$len;$i++){
if(ord($ss[$i])===0xFF&&(ord($ss[$i+1])&0xE0)===0xE0){$sp=$i;break;}
}
fseek($fp,$toff+$sp);
header('Content-Type: audio/mpeg');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Accept-Ranges: none');
header('X-Accel-Buffering: no');
function rd(&$fp,&$ord,&$ti,&$cyc,$pl,$need){
$b='';
while(strlen($b)<$need){
$c=fread($fp,$need-strlen($b));
if($c===false||$c===''){
fclose($fp);
if(++$ti>=count($ord)){
$ord=shuf($pl,++$cyc);
$ti=0;
}
$fp=fopen($ord[$ti][0],'rb');
}else $b.=$c;
}
return $b;
}
echo rd($fp,$ord,$ti,$cyc,$pl,$bps*$buf);
flush();
$int=0.5;
$cs=6000;
$nt=microtime(true)+$int;
while(!connection_aborted()){
echo rd($fp,$ord,$ti,$cyc,$pl,$cs);
flush();
if(($st=$nt-microtime(true))>0)usleep((int)($st*1e6));
$nt+=$int;
}
if(is_resource($fp))fclose($fp);
