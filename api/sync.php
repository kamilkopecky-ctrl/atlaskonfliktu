<?php
// Webová varianta cronu pro hostingy, které umí jen volání URL (jednou denně):
//   https://www.e-bezpeci.cz/atlaskonfliktu/api/sync.php
// Adresa jen převezme data z GitHubu (kamilkopecky-ctrl/atlaskonfliktu) a dá se spustit nejvýš jednou za 10 minut.
// Volitelně lze v api/config.php nastavit 'sync_key' – pak je nutné volat api/sync.php?key=KLÍČ.
require __DIR__ . '/../cron/sync_lib.php';
date_default_timezone_set('Europe/Prague');
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
$key = (string)(config()['sync_key'] ?? '');
if ($key !== '' && !hash_equals($key, (string)($_GET['key'] ?? ''))) { http_response_code(403); exit("Neplatný klíč.\n"); }
$lock = ROOT . '/cache/sync.lock';
if (is_file($lock) && time() - filemtime($lock) < 600) {
    http_response_code(429);
    exit("Synchronizace proběhla před méně než 10 minutami (" . date('j. n. Y H:i', filemtime($lock)) . "). Zkuste to později.\n");
}
if (!is_dir(ROOT . '/cache')) @mkdir(ROOT . '/cache', 0775, true);
@touch($lock);
echo "Synchronizace dat atlasu z GitHubu – " . date('j. n. Y H:i') . "\n";
echo implode("\n", sync_data_from_github()), "\n";
