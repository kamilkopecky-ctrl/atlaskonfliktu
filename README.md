# Atlas konfliktů / Conflict Atlas

[![Web](https://img.shields.io/badge/web-e--bezpeci.cz%2Fatlaskonfliktu-5cc8ff)](https://www.e-bezpeci.cz/atlaskonfliktu/)
[![Buy Me a Coffee](https://img.shields.io/badge/Buy%20Me%20a%20Coffee-podpo%C5%99it%20%2F%20support-ffdd00?logo=buymeacoffee&logoColor=000)](https://buymeacoffee.com/kopeckyk)

**🌍 [www.e-bezpeci.cz/atlaskonfliktu](https://www.e-bezpeci.cz/atlaskonfliktu/)** · [🇨🇿 Česky](#-česky) · [🇬🇧 English](#-english) · [☕ Podpora / Support](#-podpořte-projekt--support-the-project)

---

## 🇨🇿 Česky

**Atlas konfliktů** je interaktivní 3D globus a mapa, která přehledně ukazuje, kde ve světě probíhají války a ozbrojené konflikty a kde státy vedou kybernetické a hybridní operace.

Projekt vznikl jako vzdělávací a popularizační nástroj. Má pomoci studentům, učitelům, novinářům i veřejnosti rychle se zorientovat v aktuálním dění. Ke každému záznamu uvádí zdroje a vysvětluje, jak data vznikají.

**Co v atlasu najdete:**
- **Ozbrojené konflikty:** 19 konfliktů rozdělených podle intenzity (válka, ozbrojené boje, napětí, mírový proces). Karty válek ukazují vlajky stran a počet dní od začátku války, symbol ☢ označuje jaderné mocnosti.
- **Kybernetické a hybridní operace:** kyberútoky, špionáž, sabotáže, drony nad státy NATO nebo poškozování podmořských kabelů. Oblouky vedou od státu, kterému je operace přičítána, k cílovým zemím, a u každé operace je uvedeno, kdo ji připsal a s jakou jistotou.
- **AI zbraně:** volitelná vrstva se zdokumentovanými nasazeními plně autonomních a poloautonomních zbraní.
- **Globus i plochá mapa** s regiony, časová osa, vyhledávání, filtry, čeština i angličtina.
- **Otevřená data:** zobrazené záznamy lze stáhnout jako CSV (Excel) nebo JSON, metodika je přímo na webu.

Data vycházejí z ACLED, UCDP, Crisis Group CrisisWatch, EuRepoC, OSN a oficiálních vládních atribucí. Redakce je jednou měsíčně reviduje, statistiky se aktualizují automaticky.

Autorem je Institut výzkumu a vzdělávání v oblasti digitálních technologií a kyberbezpečnosti, Pedagogická fakulta Univerzity Palackého v Olomouci, v rámci projektu [E-Bezpečí](https://www.e-bezpeci.cz/).

---

## 🇬🇧 English

**Conflict Atlas** is an interactive 3D globe and map showing where wars and armed conflicts are taking place around the world, and where states conduct cyber and hybrid operations.

The project is an educational and outreach tool. It helps students, teachers, journalists and the public get a quick overview of current events. Every entry lists its sources, and the methodology explains how the data are produced.

**What you will find:**
- **Armed conflicts:** 19 conflicts grouped by intensity (war, armed fighting, tension, peace process). War cards show the flags of the parties and the number of days since the war began; the ☢ symbol marks nuclear-armed states.
- **Cyber and hybrid operations:** cyber attacks, espionage, sabotage, drones over NATO states and undersea cable damage. Arcs run from the state an operation is attributed to towards the targeted countries, with who made the attribution and how confident it is.
- **AI weapons:** an optional layer with documented combat uses of fully autonomous and semi-autonomous weapons.
- **Globe and flat map** with regions, timeline, search, filters, Czech and English.
- **Open data:** the records shown can be downloaded as CSV (Excel) or JSON; the methodology is on the website.

Data come from ACLED, UCDP, Crisis Group CrisisWatch, EuRepoC, the UN and official government attributions. Editors review them monthly; statistics update automatically.

Created by the Institute for Research and Education in Digital Technologies and Cybersecurity, Faculty of Education, Palacký University Olomouc, as part of the [E-Bezpečí](https://www.e-bezpeci.cz/) project.

---

## ☕ Podpořte projekt / Support the project

Atlas je zdarma a bez reklam. Pokud vám pomáhá ve výuce, práci nebo při sledování dění ve světě, můžete jeho další vývoj podpořit:

The atlas is free and ad-free. If it helps you in teaching, work or following world events, you can support its further development:

<a href="https://buymeacoffee.com/kopeckyk"><img src="https://img.shields.io/badge/Buy%20Me%20a%20Coffee-kopeckyk-ffdd00?style=for-the-badge&logo=buymeacoffee&logoColor=000" alt="Buy Me a Coffee"></a>

**[buymeacoffee.com/kopeckyk](https://buymeacoffee.com/kopeckyk)**

Děkujeme! / Thank you!

---

# Pro vývojáře / For developers

*Technická dokumentace je v češtině. / Technical documentation below is in Czech.*

## Funkce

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
3. Zkopírujte `api/config.sample.php` jako `api/config.php` a vyplňte přístup k DB, případně údaje ACLED a token Cloudflare. `salt` můžete nechat výchozí, aplikace si vygeneruje vlastní.
4. Nastavte zápis pro webový server do `data/` a `cache/`.
   Kontrolu instalace provede `kontrola.php` (po použití ho smažte).
5. Nastavte cron (nejlépe jako uživatel webu):

```cron
# zprávy k jednotlivým konfliktům – každou hodinu
17 * * * *  php /cesta/atlaskonfliktu/cron/update_news.php  >/dev/null
# Cloudflare Radar (DDoS toky) – denně
41 5 * * *  php /cesta/atlaskonfliktu/cron/update_radar.php >/dev/null
# ACLED (události a oběti za 30 dní) – každé pondělí
23 4 * * 1  php /cesta/atlaskonfliktu/cron/update_acled.php >/dev/null
# převzetí týdně aktualizovaných dat z GitHubu – denně
53 6 * * *  php /cesta/atlaskonfliktu/cron/sync_data.php   >/dev/null
```

Soubory `.htaccess` blokují přímý přístup do `cron/`, `sql/`, `cache/` a ke konfiguraci (Apache 2.4).
Počítadlo návštěv neukládá IP adresy ani cookies. Ukládá jen jednodenní jednosměrný otisk a denní součty, takže nepotřebuje souhlasovou lištu.

## Redakční úprava dat

1. Upravte JSON v `data/`. Každý záznam má texty `cs` i `en` a zdroje.
2. Nahrajte JSON na server. Web si ho načte sám přes `api/data.php`.
3. Volitelně spusťte `python3 scripts/build.py`. Obnoví zálohu dat uvnitř `index.html` a zkontroluje správnost JSONu.

Doporučený rytmus: **jednou měsíčně** revize podle Crisis Group CrisisWatch (vychází na začátku měsíce) a ACLED; **mimořádně** při vypuknutí války, příměří nebo oficiální atribuci.

**Automatická týdenní aktualizace:** každé pondělí se data zrevidují a uloží do tohoto repozitáře. Na web je převezme `cron/sync_data.php` (cron na serveru, denně), nebo – pokud hosting umí jen cron přes URL – adresa `https://www.e-bezpeci.cz/atlaskonfliktu/api/sync.php` (nejvýš 1× za 10 minut; volitelně s klíčem `sync_key` z `api/config.php`). Při změně se stáhnou `data/*.json` i `index.html`; předchozí verze zůstávají v `cache/prev-*`.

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
