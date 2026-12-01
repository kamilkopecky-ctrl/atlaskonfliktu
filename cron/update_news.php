<?php
// Cron (každou hodinu): obnoví mezipaměť titulků pro všechny konflikty a operace.
//   17 * * * * php /cesta/k/atlaskonfliktu/cron/update_news.php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../api/lib.php';

$items = array_merge(read_json('data/conflicts.json')['conflicts'] ?? [], read_json('data/cyber.json')['incidents'] ?? []);
foreach ($items as $it) {
    foreach (['cs', 'en'] as $lang) {
        $news = fetch_news($it['news'][$lang] ?? $it['name'][$lang], $lang);
        if ($news) file_put_contents(ROOT . "/cache/news-{$it['id']}-$lang.json", json_encode(['id' => $it['id'], 'fetched' => date('c'), 'items' => $news], JSON_UNESCAPED_UNICODE));
        usleep(800000); // šetrně k serveru Google News
    }
    echo $it['id'], "\n";
}
