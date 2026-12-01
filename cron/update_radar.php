<?php
// Cron (denně): páry zemí původ → cíl u DDoS útoků na aplikační vrstvě (Cloudflare Radar, posledních 7 dní).
//   41 5 * * * php /cesta/k/atlaskonfliktu/cron/update_radar.php
// Pozor: „původ“ je poloha zdrojových IP adres (často botnety), nikoli útočník.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../api/lib.php';

$token = config()['cloudflare_token'];
if (!$token) exit("Chybí cloudflare_token v api/config.php\n");
$json = http_get('https://api.cloudflare.com/client/v4/radar/attacks/layer7/top/attacks?dateRange=7d&limit=40&format=json',
    ["Authorization: Bearer $token"], 60);
$res = json_decode((string)$json, true);
$rows = $res['result']['top_0'] ?? [];
if (!$rows) exit("Cloudflare Radar nevrátil data\n");
$pairs = [];
foreach ($rows as $r) {
    $o = strtolower($r['originCountryAlpha2'] ?? ''); $t = strtolower($r['targetCountryAlpha2'] ?? '');
    if ($o && $t && $o !== $t) $pairs[] = ['o' => $o, 't' => $t, 'v' => (float)($r['value'] ?? 0)];
}
write_json('data/radar.json', ['source' => 'Cloudflare Radar – Layer 7 DDoS top attack pairs', 'url' => 'https://radar.cloudflare.com/security', 'range' => '7d', 'generated' => date('c'), 'pairs' => $pairs]);
echo count($pairs), " párů uloženo\n";
