<?php
// Zkopírujte jako api/config.php a vyplňte. Soubor config.php NEVKLÁDEJTE do Gitu.
return [
    // Předpona tabulek – databázi lze sdílet s aplikací AI a demokracie
    'table_prefix' => 'ak_',
    'db' => [
        'dsn'  => 'mysql:host=localhost;dbname=atlaskonfliktu;charset=utf8mb4',
        'user' => 'atlas',
        'pass' => '',
    ],
    // Účet myACLED (zdarma pro akademické využití) – https://acleddata.com/
    'acled' => ['email' => '', 'password' => '', 'window_days' => 30],
    // Cloudflare Radar API token (oprávnění "Radar: Read") – https://dash.cloudflare.com/profile/api-tokens
    'cloudflare_token' => '',
    // Náhodný řetězec pro anonymizaci návštěv (IP adresy se neukládají)
    'salt' => 'ZMENTE-NA-NAHODNY-RETEZEC',
    // Jak dlouho platí uložené zprávy (s)
    'news_ttl' => 3600,
    // Volitelný klíč pro webovou synchronizaci (api/sync.php?key=…); prázdné = adresa funguje bez klíče (max. 1× za 10 min)
    'sync_key' => '',
];
