<?php
set_time_limit(0); ignore_user_abort(false); ini_set('zlib.output_compression', 'Off'); ini_set('output_buffering', 'Off'); ini_set('implicit_flush', 1); ob_implicit_flush(true); while (ob_get_level()) ob_end_clean();
foreach (['Content-Type: audio/aac', 'Cache-Control: no-cache, no-store, must-revalidate', 'Pragma: no-cache', 'Expires: 0', 'X-Accel-Buffering: no', 'Connection: keep-alive'] as $h) header($h);
$ctx = stream_context_create(['http' => ['timeout' => 30]]);
while (!connection_aborted()) {
    if (!($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb', false, $ctx))) { http_response_code(502); exit; }
    stream_set_timeout($fp, 30); stream_set_chunk_size($fp, 8192);
    while (!feof($fp) && !connection_aborted() && ($buf = fread($fp, 8192)) !== false) { if ($buf !== '') { echo $buf; flush(); } }
    fclose($fp);
}
