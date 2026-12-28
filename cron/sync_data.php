<?php
// Cron (denně): převezme aktuální data z GitHubu (kamilkopecky-ctrl/atlaskonfliktu, větev main).
//   53 6 * * *  php /cesta/atlaskonfliktu/cron/sync_data.php >/dev/null
// Pokud hosting umí jen cron přes URL, použijte api/sync.php?key=… (viz README).
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/sync_lib.php';
echo implode("\n", sync_data_from_github()), "\n";
