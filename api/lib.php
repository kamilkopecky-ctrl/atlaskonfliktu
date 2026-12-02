<?php
declare(strict_types=1);

const ROOT = __DIR__ . '/..';

function config(): array {
    static $c = null;
    if ($c === null) {
        $f = __DIR__ . '/config.php';
        $c = is_file($f) ? require $f : require __DIR__ . '/config.sample.php';
    }
    return $c;
}

function db(): ?PDO {
    static $pdo = false;
    if ($pdo === false) {
        $d = config()['db'];
        try {
            $pdo = new PDO($d['dsn'], $d['user'], $d['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
            ensure_schema($pdo);
        } catch (Throwable $e) {
            error_log('atlas db: ' . $e->getMessage());
            $pdo = null;
        }
    }
    return $pdo;
}

function read_json(string $rel): ?array {
    $f = ROOT . '/' . $rel;
    if (!is_file($f)) return null;
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j) ? $j : null;
}

function write_json(string $rel, array $data): void {
    $f = ROOT . '/' . $rel;
    $tmp = $f . '.tmp';
    file_put_contents($tmp, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    rename($tmp, $f);
}

function json_out($data, int $maxAge = 0): void {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header($maxAge > 0 ? "Cache-Control: public, max-age=$maxAge" : 'Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function http_get(string $url, array $headers = [], int $timeout = 30): ?string {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => $timeout,
        CURLOPT_HTTPHEADER => $headers, CURLOPT_USERAGENT => 'AtlasKonfliktu/1.0 (+https://www.e-bezpeci.cz/atlaskonfliktu/)']);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($body !== false && $code >= 200 && $code < 300) ? $body : null;
}

function http_post_form(string $url, array $fields): ?string {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($fields), CURLOPT_TIMEOUT => 60]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($body !== false && $code >= 200 && $code < 300) ? $body : null;
}

/** Najde položku (konflikt nebo kyberoperaci) podle id. */
function find_item(string $id): ?array {
    foreach ([['data/conflicts.json', 'conflicts'], ['data/cyber.json', 'incidents']] as [$f, $k]) {
        foreach ((read_json($f)[$k] ?? []) as $it) if (($it['id'] ?? '') === $id) return $it;
    }
    return null;
}

/** Stáhne titulky z Google News RSS pro daný dotaz. */
function fetch_news(string $query, string $lang): array {
    $loc = $lang === 'cs' ? 'hl=cs&gl=CZ&ceid=CZ:cs' : 'hl=en-GB&gl=GB&ceid=GB:en';
    $xml = http_get('https://news.google.com/rss/search?q=' . rawurlencode($query . ' when:7d') . '&' . $loc, [], 20);
    if (!$xml) return [];
    $rss = @simplexml_load_string($xml);
    if (!$rss) return [];
    $out = [];
    foreach ($rss->channel->item as $it) {
        $out[] = [
            'title'  => trim(preg_replace('/\s+-\s+[^-]+$/u', '', (string)$it->title)),
            'link'   => (string)$it->link,
            'source' => (string)$it->source,
            'date'   => date('Y-m-d', strtotime((string)$it->pubDate) ?: time()),
        ];
        if (count($out) >= 6) break;
    }
    return $out;
}

/** Název tabulky s předponou (výchozí ak_). */
function tbl(string $name): string {
    $p = preg_replace('/[^a-z0-9_]/i', '', (string)(config()['table_prefix'] ?? 'ak_'));
    return $p . $name;
}

/** Při prvním připojení vytvoří tabulky podle sql/schema.sql (není třeba phpMyAdmin). */
function ensure_schema(PDO $pdo): void {
    $sql = ROOT . '/sql/schema.sql';
    $flag = ROOT . '/cache/.schema-' . substr(md5((string)md5_file($sql) . tbl('')), 0, 8);
    if (is_file($flag)) return;
    $body = str_replace('{p}', tbl(''), preg_replace('/^\s*--.*$/m', '', (string)file_get_contents($sql)));
    foreach (array_filter(array_map('trim', explode(';', $body))) as $stmt) $pdo->exec($stmt);
    @file_put_contents($flag, date('c'));
}

/** Tajný řetězec pro anonymizaci návštěv; pokud v konfiguraci zůstal výchozí, vygeneruje se a uloží do cache/. */
function app_salt(): string {
    $s = (string)(config()['salt'] ?? '');
    if ($s !== '' && strpos($s, 'ZMENTE') === false) return $s;
    $f = ROOT . '/cache/.salt';
    if (!is_file($f)) @file_put_contents($f, bin2hex(random_bytes(24)));
    return (string)@file_get_contents($f) ?: 'fallback-salt';
}
