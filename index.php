<?php
require_once __DIR__ . '/includes/cars.php';

$featured = ob_filter_cars(ob_load_cars(), ['sort' => 'newest']);
$featured = array_slice($featured, 0, 3);
?>
<!doctype html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ousted Biler — Brugte kvalitetsbiler i Hvalsø</title>
<meta name="description" content="Hos Ousted Biler i Hvalsø finder du nøje udvalgte brugte biler af høj kvalitet til fordelagtige priser. Familie-, første- og luksusbiler – med finansiering.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="topbar">
    <div class="topbar__inner">
        <ul class="topbar__list">
            <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92V21a1 1 0 0 1-1.11 1A19.86 19.86 0 0 1 2 4.11 1 1 0 0 1 3 3h4.09a1 1 0 0 1 1 .75 12.4 12.4 0 0 0 .69 2.81 1 1 0 0 1-.23 1L7 9a16 16 0 0 0 8 8l1.42-1.55a1 1 0 0 1 1-.23 12.4 12.4 0 0 0 2.81.69 1 1 0 0 1 .77 1z"/></svg>
                <a href="tel:+4560134109">+45 60 13 41 09</a>
            </li>
            <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="m22 6-10 7L2 6"/></svg>
                <a href="mailto:JP@Oustedbiler.dk">JP@Oustedbiler.dk</a>
            </li>
            <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                Horseager 14, 4330 Hvalsø
            </li>
        </ul>
        <ul class="topbar__list">
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Man–Fre 10–17.30 · Søn 11–15</li>
        </ul>
    </div>
</div>

<header class="header">
    <div class="header__inner">
        <a href="index.php" class="brand">
            <span class="brand__mark">OB</span>
            <span class="brand__text">
                <span class="brand__name">Ousted Biler</span>
                <span class="brand__tag">Brugte kvalitetsbiler · Hvalsø</span>
            </span>
        </a>
        <nav class="nav" aria-label="Hovednavigation">
            <button class="nav__toggle" aria-expanded="false" aria-label="Åbn menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <ul class="nav__list">
                <li><a href="index.php" class="nav__link is-active">Forside</a></li>
                <li><a href="om-os.html" class="nav__link">Om os</a></li>
                <li><a href="biler.php" class="nav__link">Biler til salg</a></li>
                <li><a href="finansiering.html" class="nav__link">Finansiering</a></li>
                <li><a href="kontakt.html" class="nav__link">Kontakt</a></li>
            </ul>
            <a href="tel:+4560134109" class="btn btn--accent nav__cta">Ring nu</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero__inner">
        <div class="hero__content">
            <span class="section__eyebrow">Siden 2019 · Hvalsø</span>
            <h1>Gode kvalitetsbiler til&nbsp;fordelagtige priser</h1>
            <p class="hero__lead">Hos Ousted Biler finder du nøje udvalgte brugte biler — fra trofaste familievogne og første‑gangs‑biler til miljøvenlige og lækre luksusbiler. Vi klargør hver bil, så den fremstår blandt de flotteste på markedet.</p>
            <div class="hero__actions">
                <a href="biler.php" class="btn btn--accent btn--lg">Se vores biler</a>
                <a href="kontakt.html" class="btn btn--ghost btn--lg" style="color:#fff;border-color:rgba(255,255,255,.4)">Book et besøg</a>
            </div>
        </div>
        <div class="hero__visual">
            <img src="assets/cars/bmw/bmw-1.jpg" alt="Klargjort bil hos Ousted Biler" loading="eager">
            <div class="hero__badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Personlig service og rådgivning
            </div>
        </div>
    </div>
</section>

<section class="usps">
    <div class="container">
        <div class="usps__grid">
            <div class="usp">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                <div>
                    <div class="usp__title">Grundigt klargjort</div>
                    <div class="usp__text">Hver bil gennemgås og gøres klar, så den fremstår fra sin bedste side.</div>
                </div>
            </div>
            <div class="usp">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <div>
                    <div class="usp__title">Fordelagtige priser</div>
                    <div class="usp__text">Konkurrencedygtige priser uden skjulte gebyrer eller overraskelser.</div>
                </div>
            </div>
            <div class="usp">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                <div>
                    <div class="usp__title">Finansiering på plads</div>
                    <div class="usp__text">Vi hjælper dig hele vejen — også med en lånepakke der passer.</div>
                </div>
            </div>
            <div class="usp">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <div>
                    <div class="usp__title">Personlig betjening</div>
                    <div class="usp__text">Du møder ejeren selv — Jan tager sig tid til netop dine ønsker.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__head">
            <span class="section__eyebrow">Vores udvalg</span>
            <h2>En bil til hver fase af livet</h2>
            <p>Uanset om du leder efter den første bil, en sikker familievogn eller en luksusoplevelse, finder du den rette løsning hos os.</p>
        </div>
        <div class="cats">
            <div class="cat">
                <div class="cat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14"/><path d="M5 17l1.5-5h11L19 17"/><circle cx="7.5" cy="17" r="1.8"/><circle cx="16.5" cy="17" r="1.8"/></svg>
                </div>
                <h3>Familiebiler</h3>
                <p>Rummelige og driftsikre biler, der trygt kan tage hele familien med på tur.</p>
            </div>
            <div class="cat">
                <div class="cat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Førstegangsbiler</h3>
                <p>Økonomiske valg med lave faste omkostninger – perfekte til den nye bilist.</p>
            </div>
            <div class="cat">
                <div class="cat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 L4 6 v6 c0 5 3.5 8.5 8 10 4.5-1.5 8-5 8-10 V6 Z"/></svg>
                </div>
                <h3>Dagligdags biler</h3>
                <p>Pålidelige biler, du kan stole på i hverdagen – år efter år.</p>
            </div>
            <div class="cat">
                <div class="cat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/><path d="M11 12 7 8l4-4 4 4-4 4z"/><path d="M13 12l4 4-4 4-4-4 4-4z"/></svg>
                </div>
                <h3>Miljøvenlige</h3>
                <p>El‑ og hybridbiler med lavt forbrug og lave emissioner – godt for både miljø og økonomi.</p>
            </div>
            <div class="cat">
                <div class="cat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15 8 22 9 17 14 18 21 12 17 6 21 7 14 2 9 9 8 12 2"/></svg>
                </div>
                <h3>Luksusbiler</h3>
                <p>Eksklusive vogne i topstand til dig, der vil have det lille ekstra.</p>
            </div>
            <div class="cat">
                <div class="cat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Tryg bilhandel</h3>
                <p>Klar dokumentation, prøvekørsel og personlig rådgivning hele vejen.</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($featured)): ?>
<section class="section section--alt">
    <div class="container">
        <div class="section__head">
            <span class="section__eyebrow">Aktuelle biler</span>
            <h2>Senest klar til prøvekørsel</h2>
            <p>Et udsnit af vores udvalg — alle klargjort og klar til at blive set.</p>
        </div>
        <div class="cars">
            <?php foreach ($featured as $car):
                $thumb = $car['thumbs'][0] ?? $car['images'][0] ?? '';
                $detailUrl = 'bil.php?slug=' . urlencode($car['slug']);
            ?>
                <article class="car">
                    <a class="car__media" href="<?= htmlspecialchars($detailUrl) ?>">
                        <?php if ($thumb): ?>
                            <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($car['title']) ?>" loading="lazy">
                        <?php endif; ?>
                        <?php if (!empty($car['tag'])): ?>
                            <span class="car__tag"><?= htmlspecialchars($car['tag']) ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="car__body">
                        <h3 class="car__title"><a href="<?= htmlspecialchars($detailUrl) ?>"><?= htmlspecialchars($car['title']) ?></a></h3>
                        <div class="car__sub"><?= htmlspecialchars($car['variant'] ?? '') ?></div>
                        <div class="car__specs">
                            <span><?= (int)($car['year'] ?? 0) ?: '–' ?></span>
                            <span><?= htmlspecialchars(ob_format_km($car['km'] ?? null)) ?></span>
                            <span><?= htmlspecialchars($car['fuel'] ?? '') ?></span>
                            <span><?= htmlspecialchars($car['gearbox'] ?? '') ?></span>
                        </div>
                        <div class="car__foot">
                            <div class="car__price"><?= htmlspecialchars(ob_format_kr($car['price'] ?? null)) ?></div>
                            <a href="<?= htmlspecialchars($detailUrl) ?>" class="btn btn--primary">Se bil</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p style="text-align:center;margin-top:2.5rem">
            <a href="biler.php" class="btn btn--ghost btn--lg">Se alle biler →</a>
        </p>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="owner">
            <div class="owner__photo">
                <svg viewBox="0 0 200 250" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="100" cy="90" r="50" fill="rgba(255,255,255,.18)"/>
                    <path d="M30 230 Q30 160 100 160 Q170 160 170 230 Z" fill="rgba(255,255,255,.18)"/>
                </svg>
            </div>
            <div>
                <span class="section__eyebrow">Mød ejeren</span>
                <h2>Jan Ousted Jeppesen</h2>
                <p>Jeg har altid levet og åndet for biler — helt fra jeg var lille har jeg drømt om at åbne min egen bilforretning. I 2019 bød muligheden sig, og siden har jeg arbejdet for at give kunderne en ærlig, gennemskuelig handel.</p>
                <p>Med mange års erfaring i klargøring og salg ved jeg, hvor meget der ligger i, at en bil fremstår som ny. Det er den filosofi, jeg står for hver dag i Hvalsø.</p>
                <blockquote>“Bilerne skal klargøres, så de fremstår som nogle af de flotteste på markedet.”</blockquote>
                <div class="owner__signature">— Jan, ejer</div>
                <a href="om-os.html" class="btn btn--primary" style="margin-top:1.25rem">Læs mere om os</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="stats">
            <div class="stat"><div class="stat__num">2019</div><div class="stat__label">Etableret</div></div>
            <div class="stat"><div class="stat__num">300+</div><div class="stat__label">Tilfredse kunder</div></div>
            <div class="stat"><div class="stat__num">100%</div><div class="stat__label">Klargjorte biler</div></div>
            <div class="stat"><div class="stat__num">1:1</div><div class="stat__label">Personlig service</div></div>
        </div>
    </div>
</section>

<div class="container">
    <section class="cta">
        <div>
            <h2>Klar til at finde din næste bil?</h2>
            <p>Kig forbi showroomet eller giv os et kald — vi tager gerne en uforpligtende snak om dine ønsker og muligheder.</p>
        </div>
        <div style="display:flex;gap:.75rem;flex-wrap:wrap">
            <a href="tel:+4560134109" class="btn btn--accent btn--lg">Ring 60 13 41 09</a>
            <a href="biler.php" class="btn btn--ghost btn--lg" style="color:#fff;border-color:rgba(255,255,255,.4)">Se biler</a>
        </div>
    </section>
</div>

<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__brand">
                <div class="brand">
                    <span class="brand__mark">OB</span>
                    <span class="brand__text">
                        <span class="brand__name" style="color:#fff">Ousted Biler</span>
                        <span class="brand__tag" style="color:#aab2bc">Brugte kvalitetsbiler</span>
                    </span>
                </div>
                <p>Brugte biler af høj kvalitet, klargjort med omhu og solgt med personlig service. Find din næste bil hos os i Hvalsø.</p>
            </div>
            <div>
                <h4>Genveje</h4>
                <ul>
                    <li><a href="index.php">Forside</a></li>
                    <li><a href="om-os.html">Om os</a></li>
                    <li><a href="biler.php">Biler til salg</a></li>
                    <li><a href="finansiering.html">Finansiering</a></li>
                    <li><a href="kontakt.html">Kontakt</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontakt</h4>
                <ul>
                    <li>Horseager 14</li>
                    <li>4330 Hvalsø</li>
                    <li><a href="tel:+4560134109">+45 60 13 41 09</a></li>
                    <li><a href="mailto:JP@Oustedbiler.dk">JP@Oustedbiler.dk</a></li>
                </ul>
            </div>
            <div>
                <h4>Åbningstider</h4>
                <ul>
                    <li>Mandag–Fredag: 10:00–17:30</li>
                    <li>Lørdag: Lukket</li>
                    <li>Søndag: 11:00–15:00</li>
                    <li style="margin-top:.5rem"><em>Eller efter aftale</em></li>
                </ul>
            </div>
        </div>
        <div class="footer__bottom">
            <span>© <span id="year"></span> Ousted Biler · CVR ved henvendelse</span>
            <span><a href="#">Privatlivspolitik</a></span>
        </div>
    </div>
</footer>

<script>document.getElementById('year').textContent = new Date().getFullYear();</script>
<script src="js/main.js"></script>
</body>
</html>
