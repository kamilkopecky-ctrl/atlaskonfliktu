<?php
// Webová varianta cronu pro hostingy, které umí jen volání URL:
//   https://www.e-bezpeci.cz/atlaskonfliktu/api/sync.php?key=VÁŠ_KLÍČ
// Klíč nastavte v api/config.php jako 'sync_key' (aspoň 20 náhodných znaků). Bez klíče je adresa vypnutá.
require __DIR__ . '/../cron/sync_lib.php';
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
$key = (string)(config()['sync_key'] ?? '');
if (strlen($key) < 20) { http_response_code(403); exit("Synchronizace přes web je vypnutá: v api/config.php chybí 'sync_key' (aspoň 20 znaků).\n"); }
if (!hash_equals($key, (string)($_GET['key'] ?? ''))) { http_response_code(403); exit("Neplatný klíč.\n"); }
$lock = ROOT . '/cache/sync.lock';
if (is_file($lock) && time() - filemtime($lock) < 60) { http_response_code(429); exit("Synchronizace proběhla před chvílí, zkuste to za minutu.\n"); }
@touch($lock);
echo implode("\n", sync_data_from_github()), "\n";
