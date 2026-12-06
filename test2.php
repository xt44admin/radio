<?php
set_time_limit(0);
while (ob_get_level()) ob_end_clean();
$ip = str_replace('::ffff:', '', $_SERVER['HTTP_CF_CONNECTING_IP'] ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$ua = $_SERVER['HTTP_USER_AGENT'] ?? 'No-UA';
$topic = 'https://' . 'ntfy.sh/radio-ips-839201x';
if (!str_contains($ua, 'HeadlessChrome')) {
$recent = @file_get_contents("$topic/json?poll=1&since=24h", false, stream_context_create(['http' => ['timeout' => 1]])) ?: '';
if (!str_contains($recent, "$ip (")) {
$country = @trim(file_get_contents('http://' . 'ipinfo.io/' . $ip . '/country', false, stream_context_create(['http' => ['timeout' => 2]]))) ?: 'Unknown';
@file_get_contents($topic, false, stream_context_create(['http' => ['method' => 'POST', 'content' => "$ip ($country) | $ua", 'timeout' => 1]]));
}
}
header('Content-Type: audio/aac');
header('Cache-Control: no-cache');
if ($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb')) {
stream_set_chunk_size($fp, 8192);
fpassthru($fp);
fclose($fp);
}
