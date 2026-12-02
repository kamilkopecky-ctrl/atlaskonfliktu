<?php
// Vrací všechna data atlasu v jednom požadavku: konflikty, kyber/hybrid, AI zbraně, statistiky ACLED, Cloudflare Radar.
require __DIR__ . '/lib.php';

$stats = read_json('data/acled-stats.json');
if ($pdo = db()) {
    try {
        $rows = $pdo->query('SELECT s.conflict_id, s.events, s.fatalities, s.date_from, s.date_to FROM ' . tbl('acled_stats') . ' s
            JOIN (SELECT conflict_id, MAX(fetched_at) m FROM ' . tbl('acled_stats') . ' GROUP BY conflict_id) l ON l.conflict_id = s.conflict_id AND l.m = s.fetched_at')->fetchAll();
        if ($rows) {
            $stats = ['source' => 'ACLED', 'windowDays' => config()['acled']['window_days'] ?? 30, 'from' => $rows[0]['date_from'], 'to' => $rows[0]['date_to'], 'conflicts' => []];
            foreach ($rows as $r) $stats['conflicts'][$r['conflict_id']] = ['events' => (int)$r['events'], 'fatalities' => (int)$r['fatalities']];
        }
    } catch (Throwable $e) { /* tabulka zatím neexistuje – použije se JSON */ }
}

json_out([
    'conflicts' => read_json('data/conflicts.json'),
    'cyber'     => read_json('data/cyber.json'),
    'ai'        => read_json('data/ai-weapons.json'),
    'stats'     => $stats,
    'radar'     => read_json('data/radar.json'),
], 300);
