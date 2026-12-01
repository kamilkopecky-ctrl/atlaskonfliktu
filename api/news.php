<?php
// Titulky zpráv k jednomu konfliktu (Google News RSS), s mezipamětí. Cron cron/update_news.php je obnovuje každou hodinu.
require __DIR__ . '/lib.php';

$id = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['id'] ?? ''));
$lang = ($_GET['lang'] ?? 'cs') === 'en' ? 'en' : 'cs';
if ($id === '' || !($item = find_item($id))) json_out(['items' => []]);

$file = ROOT . "/cache/news-$id-$lang.json";
$ttl = config()['news_ttl'] ?? 3600;
if (is_file($file) && filemtime($file) > time() - $ttl) {
    json_out(json_decode((string)file_get_contents($file), true) ?: ['items' => []], 600);
}
$query = $item['news'][$lang] ?? ($item['name'][$lang] ?? $id);
$items = fetch_news($query, $lang);
$out = ['id' => $id, 'fetched' => date('c'), 'items' => $items];
if ($items || !is_file($file)) @file_put_contents($file, json_encode($out, JSON_UNESCAPED_UNICODE));
json_out($items ? $out : (json_decode((string)@file_get_contents($file), true) ?: $out), 600);
