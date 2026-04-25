# Ousted Biler — Ny hjemmeside

En moderne, statisk hjemmeside til **Ousted Biler** i Hvalsø, tænkt som
afløser for den eksisterende side på <https://www.oustedbiler.dk/>.

## Indhold

- `index.html` — Forside med hero, USPs, kategorier, ejerpræsentation og CTA
- `om-os.html` — Om Jan Ousted Jeppesen og virksomhedens historie
- `biler.html` — Biler til salg, med kategori-filter (eksempler vises som demo)
- `finansiering.html` — Information om finansiering + interaktiv beregner
- `kontakt.html` — Kontaktinfo, kontaktformular og kort
- `css/styles.css` — Al styling (én fil, ingen build-step)
- `js/main.js` — Mobil-menu, kategori-filter, finansieringsberegner, formular

## Funktioner

- **Responsivt design** — virker fint fra mobil op til desktop
- **Statisk** — kan hostes hvor som helst (GitHub Pages, Netlify, Vercel,
  Fly.io, et almindeligt webhotel osv.)
- **Hurtig** — ingen frameworks, ingen build, kun HTML/CSS/vanilla JS
- **Tilgængelig** — semantisk HTML, ARIA-labels, god kontrast og
  tastaturnavigation
- **Finansieringsberegner** med real-time annuitetsberegning
- **Bil-filter** efter kategori (familie, første-gangs, miljøvenlig,
  luksus, dagligdag)

## Sådan ser du den lokalt

```bash
cd oustedbiler
python3 -m http.server 8000
# Åbn http://localhost:8000 i din browser
```

## Hvad mangler der før den kan gå live

- **Rigtige bilbilleder** — bilerne i `biler.html` er placeholders;
  produktbilleder skal lægges ind (`assets/cars/...`) og inline-SVG'erne
  erstattes med `<img>`.
- **Backend til kontaktformular** — `js/main.js` viser i dag bare en
  kvitterings-besked. Tilføj fx Formspree, Netlify Forms eller en
  simpel mailrelay.
- **CVR-nummer og privatlivspolitik** — placeholdere er klar i footer
  og kontaktformular.
- **Google Analytics / consent banner** hvis det ønskes.
- **Domæne og SSL** — peg `oustedbiler.dk` mod den valgte hosting.

## Designvalg

- Farver: dyb marine (`#082742` / `#0d3559`) som primærfarve, varm guld
  (`#c79c3a`) som accent — signalerer kvalitet og tillid uden at virke
  flashy.
- Typografi: *Playfair Display* til overskrifter (klassisk, premium-følelse)
  og *Inter* til brødtekst (moderne, læsevenlig).
- Layout: roligt grid, store luftige sektioner, tydelig CTA — bygget til
  at konvertere besøgende til prøvekørsler og opkald.
