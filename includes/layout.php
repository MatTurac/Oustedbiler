<?php
require_once __DIR__ . '/config.php';

function ob_e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function ob_render_topbar(): void {
    ?>
    <div class="topbar">
        <div class="topbar__inner">
            <ul class="topbar__list">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92V21a1 1 0 0 1-1.11 1A19.86 19.86 0 0 1 2 4.11 1 1 0 0 1 3 3h4.09a1 1 0 0 1 1 .75 12.4 12.4 0 0 0 .69 2.81 1 1 0 0 1-.23 1L7 9a16 16 0 0 0 8 8l1.42-1.55a1 1 0 0 1 1-.23 12.4 12.4 0 0 0 2.81.69 1 1 0 0 1 .77 1z"/></svg> <a href="tel:+4560134109">+45 60 13 41 09</a></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="m22 6-10 7L2 6"/></svg> <a href="mailto:JP@Oustedbiler.dk">JP@Oustedbiler.dk</a></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> Horseager 14, 4330 Hvalsø</li>
            </ul>
            <ul class="topbar__list">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Man–Fre 10–17.30 · Søn 11–15</li>
            </ul>
        </div>
    </div>
    <?php
}

function ob_render_header(string $active): void {
    $links = [
        'index'        => ['href' => 'index.php',        'label' => 'Forside'],
        'om-os'        => ['href' => 'om-os.html',        'label' => 'Om os'],
        'biler'        => ['href' => 'biler.php',         'label' => 'Biler til salg'],
        'finansiering' => ['href' => 'finansiering.html', 'label' => 'Finansiering'],
        'kontakt'      => ['href' => 'kontakt.html',      'label' => 'Kontakt'],
    ];
    ?>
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
                    <?php foreach ($links as $key => $l): ?>
                        <li><a href="<?= ob_e($l['href']) ?>" class="nav__link<?= $active === $key ? ' is-active' : '' ?>"><?= ob_e($l['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <a href="tel:+4560134109" class="btn btn--accent nav__cta">Ring nu</a>
            </nav>
        </div>
    </header>
    <?php
}

function ob_render_footer(): void {
    ?>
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
                <span>© <?= date('Y') ?> Ousted Biler · CVR ved henvendelse</span>
                <span><a href="admin/login.php">Admin</a> · <a href="#">Privatlivspolitik</a></span>
            </div>
        </div>
    </footer>
    <?php
}

function ob_render_head(string $title, string $description = ''): void {
    ?>
    <!doctype html>
    <html lang="da">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= ob_e($title) ?></title>
        <?php if ($description): ?><meta name="description" content="<?= ob_e($description) ?>"><?php endif; ?>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
    <?php
}

function ob_render_foot_scripts(): void {
    ?>
    <script src="js/main.js"></script>
    </body>
    </html>
    <?php
}
