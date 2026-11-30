<?php
set_time_limit(0);
ignore_user_abort(false);
ini_set('default_socket_timeout', 5);
ini_set('zlib.output_compression', 'Off');
ini_set('output_buffering', 'Off');
ini_set('implicit_flush', 1);
ob_implicit_flush(true);
while (ob_get_level()) ob_end_clean();
$ctx = stream_context_create(['http' => ['header' => "Icy-MetaData: 0\r\n", 'timeout' => 5]]);
$fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb', false, $ctx);
if (!$fp) { http_response_code(502); exit; }
header('Content-Type: audio/aac');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Accel-Buffering: no');
header('Connection: keep-alive');
stream_set_timeout($fp, 5);
stream_set_chunk_size($fp, 2048);
while (!feof($fp) && !connection_aborted() && ($buf = fread($fp, 2048)) !== false) { echo $buf; flush(); }
fclose($fp);
