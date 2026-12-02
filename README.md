# Atlas konfliktů / Conflict Atlas

Interaktivní 3D globus a mapa válek, ozbrojených konfliktů a kybernetických a hybridních operací (CZ/EN).
Běží na **https://www.e-bezpeci.cz/atlaskonfliktu/**.

Institut výzkumu a vzdělávání v oblasti digitálních technologií a kyberbezpečnosti, Pedagogická fakulta UP v Olomouci · E-Bezpečí.

## Co umí

- **Dvě vrstvy:** ozbrojené konflikty a kybernetické a hybridní operace. Přepínač je v záhlaví.
- **Globus i plochá mapa** s rychlými pohledy na regiony: Svět, Evropa, Blízký východ, Afrika, Asie, Amerika.
- **Čísla v záhlaví** fungují zároveň jako filtry. Karty válek mají vlajky stran a počítadlo dní. Symbol ☢ označuje jaderné mocnosti.
- **Volitelné vrstvy:**
  - AI zbraně: plně autonomní a poloautonomní systémy,
  - živé DDoS toky z Cloudflare Radar.
- **Detail konfliktu** obsahuje statistiky ACLED (30 dní), automaticky stahované zprávy (Google News), zdroje a odkaz na právní klasifikaci (WAR WATCH).
- **Stažení dat:** zobrazená data jako CSV (Excel) a JSON, plus metodika ve vyskakovacím okně.
- **Odkazy:** `?lang=en`, `?layer=cyber`, `?view=map`, `#ukraine`.

## Struktura

```
index.html              hotová stránka (obsahuje i zálohu dat, funguje i bez PHP)
data/conflicts.json     ozbrojené konflikty        ← redakce
data/cyber.json         kyber/hybridní operace     ← redakce
data/ai-weapons.json    nasazení AI zbraní         ← redakce
data/acled-stats.json   generuje cron (ACLED)
data/radar.json         generuje cron (Cloudflare Radar)
api/                    PHP: data.php, visit.php, news.php, lib.php, config.sample.php
cron/                   PHP skripty pro cron (ACLED, zprávy, Radar)
sql/schema.sql          tabulky MySQL
cache/                  mezipaměť zpráv (zapisovatelná)
src/template.html       zdroj stránky (vzhled, texty CZ/EN, logika)
scripts/build.py        vloží data do šablony → index.html
```

## Nasazení na e-bezpeci.cz/atlaskonfliktu

1. Nahrajte celou složku do `/atlaskonfliktu/` na webu (všechny cesty jsou relativní).
2. Vytvořte prázdnou databázi MySQL. Tabulky se vytvoří samy při prvním připojení. Databázi lze sdílet s aplikací AI a demokracie: tabulky atlasu mají předponu `ak_` (nastavitelná v `table_prefix`).
3. Zkopírujte `api/config.sample.php` jako `api/config.php` a vyplňte přístup k DB, údaje ACLED, token Cloudflare a náhodný `salt`.
4. Nastavte zápis pro webový server do `data/` a `cache/`. Ve `cache/` se ukládá i přihlášení do administrace.
   Kontrolu instalace provede `kontrola.php` (po použití ho smažte).
5. Nastavte cron (nejlépe jako uživatel webu):

```cron
# zprávy k jednotlivým konfliktům – každou hodinu
17 * * * *  php /cesta/atlaskonfliktu/cron/update_news.php  >/dev/null
# Cloudflare Radar (DDoS toky) – denně
41 5 * * *  php /cesta/atlaskonfliktu/cron/update_radar.php >/dev/null
# ACLED (události a oběti za 30 dní) – každé pondělí
23 4 * * 1  php /cesta/atlaskonfliktu/cron/update_acled.php >/dev/null
```

Soubory `.htaccess` blokují přímý přístup do `cron/`, `sql/`, `cache/` a ke konfiguraci (Apache 2.4).
Počítadlo návštěv neukládá IP adresy ani cookies. Ukládá jen jednodenní jednosměrný otisk a denní součty, takže nepotřebuje souhlasovou lištu.

## Redakční úprava dat

1. Upravte JSON v `data/`. Každý záznam má texty `cs` i `en` a zdroje.
2. Nahrajte JSON na server. Web si ho načte sám přes `api/data.php`.
3. Volitelně spusťte `python3 scripts/build.py`. Obnoví zálohu dat uvnitř `index.html` a zkontroluje správnost JSONu.

Doporučený rytmus: **jednou měsíčně** revize podle Crisis Group CrisisWatch (vychází na začátku měsíce) a ACLED; **mimořádně** při vypuknutí války, příměří nebo oficiální atribuci.

## Zdroje dat – co je k dispozici

| Zdroj | Co dává | Přístup | V atlasu |
|---|---|---|---|
| ACLED | události politického násilí, oběti, týdně | zdarma po registraci, OAuth API | ✔ cron, týdně |
| UCDP (Uppsala) | ověřená roční data, definice, měsíční „candidate“ data | API / ke stažení | metodika, globální čísla |
| Crisis Group CrisisWatch | měsíční hodnocení ~70 zemí | web, bez API | redakční revize |
| WAR WATCH (Geneva Academy) | právní klasifikace konfliktů, škody na civilistech | web, bez API | odkaz v detailu |
| Google News RSS | aktuální titulky | volně | ✔ cron, hodinově |
| ReliefWeb (OCHA) | humanitární zprávy | API se schváleným `appname` | připraveno k doplnění |
| EuRepoC | databáze kyberincidentů (60 proměnných) | ke stažení (Zenodo), API na vyžádání | podklad kyber vrstvy |
| Cloudflare Radar | DDoS útoky: páry zemí původ → cíl | zdarma s API tokenem | ✔ cron, denně |
| Kaspersky Cybermap, Check Point ThreatMap, Radware Live Threat Map, Digital Attack Map (Google/NETSCOUT) | „živé“ mapy útoků | proprietární telemetrie firem, bez veřejných dat | jen inspirace vzhledu |

## Licence a citace

Při použití dat citujte atlas i původní poskytovatele (ACLED, UCDP a další podle jejich podmínek).
