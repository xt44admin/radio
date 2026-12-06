<?php
set_time_limit(0);
ignore_user_abort(true);
while (ob_get_level()) ob_end_clean();
header('Content-Type: audio/aac');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('X-Accel-Buffering: no');
$ctx = stream_context_create(['http' => ['header' => "User-Agent: Lavf/60.16.100\r\nIcy-MetaData: 0\r\n", 'timeout' => 10]]);
if ($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb', false, $ctx)) {
stream_set_timeout($fp, 86400);
stream_set_read_buffer($fp, 0);
while (!feof($fp) && connection_status() === 0 && ($c = fread($fp, 8192)) !== false && $c !== '') {
echo $c;
flush();
}
fclose($fp);
}
