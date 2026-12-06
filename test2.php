<?php
set_time_limit(0);
while (ob_get_level()) ob_end_clean();
$ip = str_replace('::ffff:', '', $_SERVER['HTTP_CF_CONNECTING_IP'] ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$country = @trim(file_get_contents('http://ip-api.com' . $ip . '?fields=country', false, stream_context_create(['http' => ['timeout' => 1]]))) ?: 'Unknown';
error_log("LISTENER: $ip ($country)");
header('Content-Type: audio/aac');
header('Cache-Control: no-cache');
if ($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb')) {
stream_set_chunk_size($fp, 8192);
fpassthru($fp);
fclose($fp);
}
