<?php
// Společná logika převzetí dat z GitHubu (volá ji cron/sync_data.php i api/sync.php).
require_once __DIR__ . '/../api/lib.php';

function sync_data_from_github(): array {
    $base = config()['sync_url'] ?? 'https://raw.githubusercontent.com/kamilkopecky-ctrl/atlaskonfliktu/main/';
    $files = ['data/conflicts.json' => 'conflicts', 'data/cyber.json' => 'incidents', 'data/ai-weapons.json' => 'items'];
    $log = [];
    $changed = false;
    foreach ($files as $rel => $key) {
        $body = http_get($base . $rel . '?t=' . time(), [], 30);
        $json = $body ? json_decode($body, true) : null;
        if (!is_array($json) || empty($json[$key]) || !is_array($json[$key]) || empty($json['updated'])) {
            $log[] = "$rel: přeskočeno (nepodařilo se stáhnout nebo neplatný obsah)";
            continue;
        }
        $current = read_json($rel);
        if ($current && json_encode($current) === json_encode($json)) {
            $log[] = "$rel: beze změny ({$json['updated']})";
            continue;
        }
        if (is_file(ROOT . "/$rel")) @copy(ROOT . "/$rel", ROOT . '/cache/prev-' . basename($rel));
        write_json($rel, $json);
        $changed = true;
        $log[] = "$rel: aktualizováno na {$json['updated']} (" . count($json[$key]) . " záznamů)";
    }
    // Při změně dat stáhnout i sestavený index.html (obsahuje záložní kopii dat a případné úpravy vzhledu).
    if ($changed) {
        $html = http_get($base . 'index.html?t=' . time(), [], 30);
        if ($html && strlen($html) > 50000 && str_contains($html, '</html>') && str_contains($html, 'globe')) {
            if (is_file(ROOT . '/index.html')) @copy(ROOT . '/index.html', ROOT . '/cache/prev-index.html');
            $tmp = ROOT . '/index.html.tmp';
            if (file_put_contents($tmp, $html) !== false && rename($tmp, ROOT . '/index.html')) $log[] = 'index.html: aktualizováno';
            else $log[] = 'index.html: nepodařilo se zapsat (zkontrolujte práva k zápisu)';
        } else {
            $log[] = 'index.html: přeskočeno (neplatný obsah)';
        }
    }
    return $log;
}
