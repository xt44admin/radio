<?php
if (isset($_GET['logs'])) {
header('Content-Type: text/plain');
exit(@file_get_contents('/tmp/ips.txt') ?: 'No logs on this worker yet.');
}
set_time_limit(0);
while (ob_get_level()) ob_end_clean();
$ip = str_replace('::ffff:', '', $_SERVER['HTTP_CF_CONNECTING_IP'] ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$country = @trim(file_get_contents('http://' . 'ipinfo.io/' . $ip . '/country', false, stream_context_create(['http' => ['timeout' => 2]]))) ?: 'Unknown';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? 'No-UA';
@file_put_contents('/tmp/ips.txt', date('Y-m-d H:i:s') . " - $ip ($country) | $ua\n", FILE_APPEND);
header('Content-Type: audio/aac');
header('Cache-Control: no-cache');
if ($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb')) {
stream_set_chunk_size($fp, 8192);
fpassthru($fp);
fclose($fp);
}
