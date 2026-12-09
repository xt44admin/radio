<?php
set_time_limit(0);
while (ob_get_level()) ob_end_clean();
$ip = str_replace('::ffff:', '', $_SERVER['HTTP_CF_CONNECTING_IP'] ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$topic = 'https://' . 'ntfy.sh/radio-ips-839201x';
$recent = @file_get_contents("$topic/json?poll=1m", false, stream_context_create(['http' => ['timeout' => 1]])) ?: '';
if (!str_contains($recent, "$ip (")) {
$info = json_decode(@file_get_contents('http://' . 'ipinfo.io/' . $ip . '/json', false, stream_context_create(['http' => ['timeout' => 2]])), true) ?: [];
if (!preg_match('/amazon|ovh|google/i', $info['org'] ?? '')) {
$code = $info['country'] ?? '';
$country = $code ? (Locale::getDisplayRegion("-$code", 'en') ?: $code) : 'Unknown';
@file_get_contents($topic, false, stream_context_create(['http' => ['method' => 'POST', 'content' => "$ip ($country)", 'timeout' => 1]]));
}
}
header('Content-Type: audio/aac');
header('Cache-Control: no-cache');
if ($fp = @fopen('http://79.111.14.76:8002/beatdown', 'rb')) {
fpassthru($fp);
fclose($fp);
}
