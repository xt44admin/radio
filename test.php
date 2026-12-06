<?php
set_time_limit(0);
while (ob_get_level()) ob_end_clean();
header('Content-Type: audio/aac');
header('Cache-Control: no-cache');
if ($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb')) {
stream_set_chunk_size($fp, 65536);
fpassthru($fp);
fclose($fp);
}
