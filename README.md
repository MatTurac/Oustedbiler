# Ousted Biler — Hjemmeside

Moderne hjemmeside til **Ousted Biler** i Hvalsø.

Repo'et indeholder **to versioner** af samme site:

- **`main`** — statisk demo-version. Kan hostes hvor som helst (GitHub Pages,
  one.com, et hvilket som helst webhotel). Bilerne hentes med JavaScript
  fra `data/cars.json`. **Ingen admin-funktion** — biler redigeres ved at
  redigere `data/cars.json` direkte (eller via PHP-versionen).
- **`claude/optimize-website-admin-04t24`** — PHP-version med rigtigt
  admin-panel (login, tilføj/slet biler, billede-upload). Klar til
  deployment på one.com (PHP 8+).

## Filer (statisk demo)

```
index.html          Forside med hero + 3 nyeste biler (loaded via JS)
biler.html          Bilist med live filtre (søg, mærke, brændstof, gear,
                    type, årgang, pris, km, sortering)
bil.html            Detalje-side med billedgalleri (bil.html?slug=…)
om-os.html          Om Jan og Ousted Biler
finansiering.html   Resurs Bank-integration + lånekalkulator
kontakt.html        Kontaktinfo + formular (demo)
data/cars.json      Bil-database (redigér manuelt for at tilføje/fjerne)
assets/cars/        Bilbilleder (full + thumbs)
css/styles.css      Al styling
js/main.js          Loader cars.json, filtre, galleri, kalkulator
.nojekyll           Slår Jekyll fra på Pages
```

## Sådan ses siden lokalt

```bash
python3 -m http.server 8000
# Åbn http://localhost:8000
```

(eller `php -S localhost:8000` hvis du har PHP installeret).

## Deployment

### GitHub Pages
1. Settings → Pages → Source: `Deploy from a branch` → `main` / `(root)` → Save.
2. Vent 1–2 minutter; siden ligger på
   `https://matturac.github.io/oustedbiler/`.

### one.com
1. Upload alle filer (incl. skjulte) til webhotellets `public_html/`.
2. Hvis du vil have det rigtige admin-panel: deploy
   PHP-versionen fra branchen `claude/optimize-website-admin-04t24`
   i stedet — den indeholder samme sider plus `/admin/` med login,
   billede-upload og slet-funktion.

## Tilføj eller fjern biler (i denne demo)

Redigér `data/cars.json` direkte. Hver bil har felterne:

```json
{
    "id": "car-...",
    "slug": "url-sluggen",
    "brand": "Toyota",
    "model": "Corolla",
    "variant": "1,8 Hybrid",
    "title": "Toyota Corolla",
    "year": 2022, "month": 1,
    "km": 50000, "price": 159000,
    "fuel": "Hybrid", "gearbox": "Automatik",
    "power_hk": 122, "body": "Stationcar",
    "color": "Sort", "doors": 5,
    "tag": "Hybrid",
    "description": "Fri tekst …",
    "category": ["miljo", "familie", "dagligdag"],
    "images": ["assets/cars/.../...jpg", "..."],
    "thumbs": ["assets/cars/.../thumbs/...jpg", "..."]
}
```

Læg billederne i `assets/cars/<bilens-mappenavn>/` og en thumb-version
(typisk 600 px bred) i samme mappes `thumbs/`-undermappe.

## Designvalg

- Farver: dyb marine `#082742` / `#0d3559` som primærfarve, varm guld
  `#c79c3a` som accent, Resurs Banks rød `#ec1c24` til finansieringsblokken.
- Typografi: *Playfair Display* til overskrifter, *Inter* til brødtekst.
- Layout: roligt grid, store luftige sektioner, tydelig CTA.
