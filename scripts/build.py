#!/usr/bin/env python3
"""Sestaví index.html: vloží data jako zálohu přímo do stránky a vytvoří textový seznam pro vyhledávače.

Použití:  python3 scripts/build.py
Na serveru stránka vždy načte aktuální data přes api/data.php (nebo data/*.json).
"""
import html, json
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
load = lambda n: json.loads((ROOT / "data" / n).read_text(encoding="utf-8"))
conf, cyber, ai = load("conflicts.json"), load("cyber.json"), load("ai-weapons.json")

# --- kontrola dat ---
ids = set()
for c in conf["conflicts"]:
    for k in ["id", "level", "lat", "lng", "scale", "since", "phase", "countries", "sides", "name", "place", "start", "type", "summary", "sources"]:
        assert k in c, f"{c.get('id')}: chybí {k}"
    assert c["level"] in {"war", "major", "tension", "calm"}, c["id"]
    assert len(c["sides"]) == 2 and c["id"] not in ids, c["id"]
    for k in ("name", "place", "start", "type", "summary"):
        assert c[k].get("cs") and c[k].get("en"), f"{c['id']}: {k} cs/en"
    ids.add(c["id"])
for c in cyber["incidents"]:
    assert c["kind"] in {"cyber", "hybrid"} and c["attribution"]["level"] in {"official", "researchers", "suspected", "unknown"}, c["id"]
    for k in ("name", "summary"):
        assert c[k].get("cs") and c[k].get("en"), f"{c['id']}: {k}"
for a in ai["items"]:
    assert a["autonomy"] in {"full", "semi"} and a["certainty"] in {"confirmed", "reported", "contested"}, a["id"]

dump = lambda d: json.dumps(d, ensure_ascii=False, separators=(",", ":")).replace("</", "<\\/")
e = html.escape
noscript = "<h1>Atlas konfliktů</h1><h2>Ozbrojené konflikty</h2><ul>" + "".join(
    f"<li><b>{e(c['name']['cs'])}</b> ({e(c['place']['cs'])}, od {e(c['start']['cs'])}): {e(c['summary']['cs'])}</li>" for c in conf["conflicts"]
) + "</ul><h2>Kybernetické a hybridní operace</h2><ul>" + "".join(
    f"<li><b>{e(c['name']['cs'])}</b> ({c['date']}): {e(c['summary']['cs'])}</li>" for c in cyber["incidents"]
) + "</ul>"

page = (ROOT / "src" / "template.html").read_text(encoding="utf-8")
for k, v in {"/*__CONFLICTS__*/": dump(conf), "/*__CYBER__*/": dump(cyber), "/*__AI__*/": dump(ai), "/*__NOSCRIPT__*/": noscript}.items():
    assert k in page, k
    page = page.replace(k, v)
(ROOT / "index.html").write_text(page, encoding="utf-8")
print(f"index.html: {len(conf['conflicts'])} konfliktů, {len(cyber['incidents'])} kyber/hybrid, {len(ai['items'])} AI zbraní")
