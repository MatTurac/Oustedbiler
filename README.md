# Ousted Biler — Ny hjemmeside

Moderne hjemmeside til **Ousted Biler** i Hvalsø — afløser den gamle side
på <https://www.oustedbiler.dk/>. Bygget som almindelig HTML/CSS/JS oven
på en lille PHP-backend, så den kan hostes direkte på **one.com** uden
behov for en database.

## Hvad siden kan

- **Dynamisk billiste** med rigtige billeder (`biler.php`).
- **Avanceret filtrering**: søg, mærke, brændstof, gearkasse, type,
  årgang, pris, max km — plus sortering (årgang, pris, km).
- **Bil-detaljeside** (`bil.php?slug=…`) med billedgalleri,
  fuld speclist og direkte kontakt-CTA.
- **Admin-panel** under `/admin/` til login, oprettelse, redigering og
  sletning af biler — inkl. drag-and-drop billede-upload som
  automatisk skaleres og komprimeres til to størrelser
  (1600 px fuld, 600 px thumb).
- **Resurs Bank-finansieringsberegner** der regner månedlig ydelse,
  ÅOP, samlet kreditbeløb og samlet tilbagebetaling. Knappen
  "Søg dette lån hos Resurs Bank" sender brugeren til Resurs Banks
  ansøgning med beløb og løbetid forudfyldt.
- **De 11 biler fra den gamle hjemmeside** er importeret med rigtige
  billeder og specs i `data/cars.json` (lokal kopi i `assets/cars/…`).
- **Tilgængelighed og responsiv** — mobile-first, semantisk HTML,
  ARIA-labels, god kontrast.
- **Sikkerhed**: CSRF-token på admin-formularer, bcrypt-hashed
  adgangskode, sessioner med regenereret ID, `data/` og `includes/`
  blokeret via `.htaccess`, PHP-eksekvering disabled i `uploads/`.

## Filstruktur

```
.
├── index.php              # Forside (henter 3 nyeste biler dynamisk)
├── biler.php              # Listings + filter
├── bil.php                # Bil-detalje (?slug=...)
├── om-os.html             # Statisk
├── finansiering.html      # Resurs Bank-blok + beregner
├── kontakt.html           # Statisk + formular (demo)
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── index.php          # Dashboard / billiste
│   ├── car-edit.php       # Tilføj og redigér biler + upload billeder
│   ├── car-delete.php
│   └── account.php        # Skift brugernavn / adgangskode
├── includes/
│   ├── config.php         # Stier og defaults
│   ├── auth.php           # Login, sessions, CSRF
│   ├── cars.php           # JSON-store, filtrering, billede-upload
│   └── layout.php         # Genbrugte topbar/header/footer
├── data/
│   ├── cars.json          # Bil-database
│   ├── admin.json         # Admin-bruger (genereres ved første login)
│   └── .htaccess          # Blokerer direkte HTTP-adgang
├── uploads/cars/          # Admin-uploadede billeder (skaleret + thumbs)
├── assets/cars/           # Importerede billeder fra den gamle side
├── css/styles.css
├── js/main.js
├── .htaccess              # DirectoryIndex, mod_rewrite, cache, gzip
└── README.md
```

## Sådan ses siden lokalt

PHP 8+ skal være installeret.

```bash
cd Oustedbiler
php -S 127.0.0.1:8000
# Åbn http://127.0.0.1:8000/ i din browser
```

Forsiden ligger på `/`, billisten på `/biler.php`, admin på
`/admin/login.php`.

## Login som admin (default-credentials)

Første gang `admin/login.php` rammes oprettes `data/admin.json` med
disse default-credentials:

| Brugernavn | Adgangskode         |
| ---------- | ------------------- |
| `admin`    | `OustedBiler2026!`  |

> **VIGTIGT:** Skift adgangskoden første gang du logger ind under
> *Admin → Konto*. Default-koden er kun til ibrugtagning.

## Tilføj og fjern biler

Login → *Admin* → *+ Tilføj bil*. Felter:

- Mærke, model, variant
- Årgang + måned, km, pris
- Brændstof, gearkasse, hk, karosseri, døre, farve
- Tag/badge (fx "Klargjort"), kategorier (kommasepareret),
  fri-tekst beskrivelse
- Billeder (jpg/png/webp, op til 8 MB pr. billede — flere ad gangen)

Når formularen gemmes, slugges titlen automatisk til en pæn URL
(`bil.php?slug=…`), billederne komprimeres til 1600 px og en
600 px-thumb, og bilen vises straks på forsiden og listingen.

For at fjerne en bil: klik **Slet** i admin-tabellen — alle
tilhørende billeder slettes også fra disk.

## Resurs Bank-integration

Beregneren på `finansiering.html` bruger Resurs Banks typiske
parametre:

- Stiftelsesomkostninger 1.495 kr. (financerbart med i lånet).
- Renten justerbar 3,5–12 % p.a. (default 6,95 %).
- Løbetid 12–96 måneder.

Beregningen viser månedlig ydelse, omtrentlig ÅOP, samlet kreditbeløb
og samlet tilbagebetaling. **Søg dette lån hos Resurs Bank**-knappen
sender kunden videre til <https://www.resursbank.dk/lan-penge/billan/ansog>
med `amount` og `months` præudfyldt.

> Hvis Resurs Bank på et tidspunkt udleverer en officiel embed-widget
> eller iframe, kan den indsættes direkte i `<aside class="calc">`-blokken
> i `finansiering.html` i stedet for den nuværende beregner.

## Deployment til one.com

one.com tilbyder PHP 8 + FTP/SSH som standard. Upload sker typisk via
**File Manager** eller FTP.

1. **Forbered**
   - Sørg for at one.com-webhotellet kører PHP 8.0 eller nyere
     (Indstillinger → PHP-version).
   - Opret evt. underdomæne, eller pege `oustedbiler.dk` mod webhotellet.

2. **Upload**
   - Pak hele projektet ud i webhotellets `public_html/` (eller root for
     domænet).
   - Sørg for at skjulte filer kommer med — særligt `.htaccess`,
     `data/.htaccess`, `uploads/cars/.htaccess`.

3. **Rettigheder**
   - `data/`         skal være skrivbar af PHP (typisk 755 / 775).
   - `uploads/cars/` skal være skrivbar af PHP (typisk 755 / 775).
   - `data/admin.json` bør være `600` (auto-sat, men dobbelttjek).

4. **Første login**
   - Gå til `https://oustedbiler.dk/admin/login.php`.
   - Log ind med default-credentials (se ovenfor).
   - Gå straks til *Konto* og skift adgangskoden.

5. **HTTPS**
   - Aktivér gratis Let's Encrypt-certifikat i one.com-kontrolpanelet.
   - Tilføj evt. en HTTPS-redirect i `.htaccess`:

     ```apache
     RewriteCond %{HTTPS} !=on
     RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
     ```

6. **Backup**
   - one.com har automatisk daglig backup, men du kan med fordel
     downloade `data/cars.json` og `uploads/cars/` regelmæssigt
     (alt indhold ligger der — der er ingen database).

## Hvad mangler der før komplet go-live

- **Backend til kontaktformular**. I dag viser `kontakt.html` blot en
  kvitterings-besked. Tilføj enten Formspree, en simpel `mail()`-PHP
  endpoint, eller en mailrelay.
- **CVR-nummer og privatlivspolitik** — placeholdere i footer er klar.
- **Cookie-banner / Google Analytics** hvis det ønskes.
- **Resurs Banks officielle API/widget** kan erstatte den nuværende
  beregner, hvis Resurs Bank udleverer den.

## Designvalg

- Farver: dyb marine (`#082742` / `#0d3559`) som primærfarve, varm guld
  (`#c79c3a`) som accent. Resurs Banks røde (`#ec1c24`) bruges kun
  til markeringer i finansieringsblokken.
- Typografi: *Playfair Display* til overskrifter (klassisk, premium),
  *Inter* til brødtekst (moderne, læsevenlig).
- Layout: roligt grid, store luftige sektioner, tydelig CTA.
