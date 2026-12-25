<?php
// Cron (denně): stáhne aktuální redakční data z GitHubu do složky data/.
// Data se jednou měsíčně revidují v repozitáři kamilkopecky-ctrl/atlaskonfliktu; tento skript je přenese na web.
//   53 6 * * *  php /cesta/atlaskonfliktu/cron/sync_data.php >/dev/null
// Soubor se přepíše jen tehdy, když je stažený JSON platný a obsahuje očekávaná data.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../api/lib.php';

$base = config()['sync_url'] ?? 'https://raw.githubusercontent.com/kamilkopecky-ctrl/atlaskonfliktu/main/data/';
$files = ['conflicts.json' => 'conflicts', 'cyber.json' => 'incidents', 'ai-weapons.json' => 'items'];

foreach ($files as $file => $key) {
    $body = http_get($base . $file . '?t=' . time(), [], 30);
    $json = $body ? json_decode($body, true) : null;
    if (!is_array($json) || empty($json[$key]) || !is_array($json[$key]) || empty($json['updated'])) {
        echo "$file: přeskočeno (nepodařilo se stáhnout nebo neplatný obsah)\n";
        continue;
    }
    $current = read_json("data/$file");
    if ($current && ($current['updated'] ?? '') === $json['updated'] && count($current[$key] ?? []) === count($json[$key])) {
        echo "$file: beze změny ({$json['updated']})\n";
        continue;
    }
    if (is_file(ROOT . "/data/$file")) copy(ROOT . "/data/$file", ROOT . "/cache/prev-$file");
    write_json("data/$file", $json);
    echo "$file: aktualizováno na {$json['updated']} (" . count($json[$key]) . " záznamů)\n";
}
