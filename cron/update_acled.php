<?php
// Cron (týdně): počty násilných událostí a hlášených obětí z ACLED za posledních N dní.
//   23 4 * * 1 php /cesta/k/atlaskonfliktu/cron/update_acled.php
// Výsledek: tabulka ak_acled_stats (historie) + data/acled-stats.json (záloha pro web).
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../api/lib.php';

$cfg = config()['acled'];
if (!$cfg['email'] || !$cfg['password']) exit("Chybí přihlašovací údaje ACLED v api/config.php\n");
$window = (int)($cfg['window_days'] ?? 30);
$to = new DateTime('-7 days');                 // ACLED publikuje se zpožděním
$from = (clone $to)->modify('-' . ($window - 1) . ' days');

$tok = json_decode((string)http_post_form('https://acleddata.com/oauth/token', [
    'username' => $cfg['email'], 'password' => $cfg['password'], 'grant_type' => 'password', 'client_id' => 'acled']), true)['access_token'] ?? null;
if (!$tok) exit("Přihlášení do ACLED selhalo\n");

$VIOLENT = ['Battles' => 1, 'Explosions/Remote violence' => 1, 'Violence against civilians' => 1];
$conflicts = read_json('data/conflicts.json')['conflicts'] ?? [];
$countries = array_unique(array_merge(...array_map(fn($c) => $c['acled'] ?? [], $conflicts)));
$per = [];
foreach ($countries as $country) {
    $per[$country] = ['events' => 0, 'fatalities' => 0];
    for ($page = 1; ; $page++) {
        $q = http_build_query(['country' => $country, 'event_date' => $from->format('Y-m-d') . '|' . $to->format('Y-m-d'),
            'event_date_where' => 'BETWEEN', 'fields' => 'event_type|fatalities', 'limit' => 5000, 'page' => $page, '_format' => 'json']);
        $rows = json_decode((string)http_get("https://acleddata.com/api/acled/read?$q", ["Authorization: Bearer $tok"], 120), true)['data'] ?? [];
        foreach ($rows as $r) if (isset($VIOLENT[$r['event_type'] ?? ''])) { $per[$country]['events']++; $per[$country]['fatalities'] += (int)$r['fatalities']; }
        if (count($rows) < 5000) break;
    }
    echo "$country: {$per[$country]['events']} / {$per[$country]['fatalities']}\n";
}

$out = ['source' => 'ACLED', 'generated' => date('Y-m-d'), 'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d'), 'windowDays' => $window, 'conflicts' => []];
$pdo = db();
$ins = $pdo ? $pdo->prepare('INSERT INTO ' . tbl('acled_stats') . ' (conflict_id, date_from, date_to, events, fatalities, fetched_at) VALUES (?,?,?,?,?,NOW())') : null;
foreach ($conflicts as $c) {
    if (empty($c['acled'])) continue;
    $e = array_sum(array_map(fn($n) => $per[$n]['events'] ?? 0, $c['acled']));
    $f = array_sum(array_map(fn($n) => $per[$n]['fatalities'] ?? 0, $c['acled']));
    $out['conflicts'][$c['id']] = ['events' => $e, 'fatalities' => $f];
    $ins?->execute([$c['id'], $out['from'], $out['to'], $e, $f]);
}
write_json('data/acled-stats.json', $out);
echo "Hotovo\n";
