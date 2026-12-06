<?php
set_time_limit(0);
ignore_user_abort(false);
ini_set('zlib.output_compression', 'Off');
ini_set('output_buffering', 'Off');
ini_set('implicit_flush', 1);
ob_implicit_flush(true);
while (ob_get_level()) {
ob_end_clean();
}
$headers = [
'Content-Type: audio/aac',
'Cache-Control: no-cache, no-store, must-revalidate',
'Pragma: no-cache',
'Expires: 0',
'X-Accel-Buffering: no',
'Connection: keep-alive',
];
foreach ($headers as $header) {
header($header);
}
$streamUrl = 'http://79.111.14.76:8002/beatdown';
while (!connection_aborted()) {
$ch = curl_init($streamUrl);
curl_setopt_array($ch, [
CURLOPT_FOLLOWLOCATION => true,
CURLOPT_BUFFERSIZE => 8192,
CURLOPT_CONNECTTIMEOUT => 10,
CURLOPT_TIMEOUT => 0,
CURLOPT_LOW_SPEED_LIMIT => 1024,
CURLOPT_LOW_SPEED_TIME => 10,
CURLOPT_WRITEFUNCTION => function ($ch, $data) {
if (connection_aborted()) {
return 0;
}
echo $data;
flush();
return strlen($data);
},
]);
curl_exec($ch);
curl_close($ch);
}
