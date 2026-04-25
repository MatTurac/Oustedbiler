<?php
require_once __DIR__ . '/includes/cars.php';
require_once __DIR__ . '/includes/layout.php';

$all = ob_load_cars();
$f = [
    'q'         => $_GET['q']         ?? '',
    'brand'     => $_GET['brand']     ?? '',
    'fuel'      => $_GET['fuel']      ?? '',
    'gearbox'   => $_GET['gearbox']   ?? '',
    'category'  => $_GET['category']  ?? '',
    'year_min'  => $_GET['year_min']  ?? '',
    'year_max'  => $_GET['year_max']  ?? '',
    'price_min' => $_GET['price_min'] ?? '',
    'price_max' => $_GET['price_max'] ?? '',
    'km_max'    => $_GET['km_max']    ?? '',
    'sort'      => $_GET['sort']      ?? 'newest',
];
$cars = ob_filter_cars($all, $f);

$brands   = ob_distinct($all, 'brand');
$fuels    = ob_distinct($all, 'fuel');
$gearboxes = ob_distinct($all, 'gearbox');

$categories = [
    'familie'   => 'Familiebiler',
    'forste'    => 'Førstegangsbiler',
    'miljo'     => 'Miljøvenlige',
    'luksus'    => 'Luksus',
    'dagligdag' => 'Dagligdag',
];

ob_render_head('Biler til salg — Ousted Biler', 'Se vores aktuelle udvalg af brugte biler i Hvalsø — søg på mærke, brændstof, gear, årgang, pris og kilometer.');
ob_render_topbar();
ob_render_header('biler');
?>

<section class="page-head">
    <div class="container">
        <div class="page-head__crumbs"><a href="index.php">Forside</a> &nbsp;/&nbsp; Biler til salg</div>
        <h1>Vores aktuelle udvalg</h1>
        <p>Alle biler er klargjort og klar til prøvekørsel. Brug filtrene for at finde din næste bil hurtigt.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <form class="filters-bar" method="get" action="biler.php" id="filters-form">
            <div class="filters-bar__row">
                <div class="filters-bar__field filters-bar__field--grow">
                    <label for="f-q">Søg</label>
                    <input id="f-q" name="q" type="search" value="<?= ob_e($f['q']) ?>" placeholder="Mærke eller model — fx Toyota">
                </div>
                <div class="filters-bar__field">
                    <label for="f-brand">Mærke</label>
                    <select id="f-brand" name="brand">
                        <option value="">Alle mærker</option>
                        <?php foreach ($brands as $b): ?>
                            <option value="<?= ob_e($b) ?>" <?= strcasecmp($b, $f['brand']) === 0 ? 'selected' : '' ?>><?= ob_e($b) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filters-bar__field">
                    <label for="f-fuel">Brændstof</label>
                    <select id="f-fuel" name="fuel">
                        <option value="">Alle</option>
                        <?php foreach ($fuels as $b): ?>
                            <option value="<?= ob_e($b) ?>" <?= strcasecmp($b, $f['fuel']) === 0 ? 'selected' : '' ?>><?= ob_e($b) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filters-bar__field">
                    <label for="f-gear">Gear</label>
                    <select id="f-gear" name="gearbox">
                        <option value="">Alle</option>
                        <?php foreach ($gearboxes as $b): ?>
                            <option value="<?= ob_e($b) ?>" <?= strcasecmp($b, $f['gearbox']) === 0 ? 'selected' : '' ?>><?= ob_e($b) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filters-bar__field">
                    <label for="f-cat">Type</label>
                    <select id="f-cat" name="category">
                        <option value="">Alle typer</option>
                        <?php foreach ($categories as $key => $label): ?>
                            <option value="<?= ob_e($key) ?>" <?= $key === $f['category'] ? 'selected' : '' ?>><?= ob_e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="filters-bar__row">
                <div class="filters-bar__field">
                    <label for="f-year-min">Årgang fra</label>
                    <input id="f-year-min" name="year_min" type="number" min="1980" max="<?= (int)date('Y') + 1 ?>" value="<?= ob_e($f['year_min']) ?>" placeholder="<?= (int)date('Y') - 15 ?>">
                </div>
                <div class="filters-bar__field">
                    <label for="f-year-max">Årgang til</label>
                    <input id="f-year-max" name="year_max" type="number" min="1980" max="<?= (int)date('Y') + 1 ?>" value="<?= ob_e($f['year_max']) ?>" placeholder="<?= (int)date('Y') ?>">
                </div>
                <div class="filters-bar__field">
                    <label for="f-price-min">Pris fra (kr.)</label>
                    <input id="f-price-min" name="price_min" type="number" min="0" step="1000" value="<?= ob_e($f['price_min']) ?>" placeholder="0">
                </div>
                <div class="filters-bar__field">
                    <label for="f-price-max">Pris til (kr.)</label>
                    <input id="f-price-max" name="price_max" type="number" min="0" step="1000" value="<?= ob_e($f['price_max']) ?>" placeholder="500.000">
                </div>
                <div class="filters-bar__field">
                    <label for="f-km-max">Maks. km</label>
                    <input id="f-km-max" name="km_max" type="number" min="0" step="1000" value="<?= ob_e($f['km_max']) ?>" placeholder="200.000">
                </div>
                <div class="filters-bar__field">
                    <label for="f-sort">Sortér</label>
                    <select id="f-sort" name="sort">
                        <option value="newest"     <?= $f['sort'] === 'newest'     ? 'selected' : '' ?>>Årgang nyeste først</option>
                        <option value="oldest"     <?= $f['sort'] === 'oldest'     ? 'selected' : '' ?>>Årgang ældste først</option>
                        <option value="price_asc"  <?= $f['sort'] === 'price_asc'  ? 'selected' : '' ?>>Pris laveste først</option>
                        <option value="price_desc" <?= $f['sort'] === 'price_desc' ? 'selected' : '' ?>>Pris højeste først</option>
                        <option value="km_asc"     <?= $f['sort'] === 'km_asc'     ? 'selected' : '' ?>>Km lavest først</option>
                        <option value="km_desc"    <?= $f['sort'] === 'km_desc'    ? 'selected' : '' ?>>Km højeste først</option>
                    </select>
                </div>
            </div>

            <div class="filters-bar__actions">
                <button type="submit" class="btn btn--primary">Vis biler</button>
                <a href="biler.php" class="btn btn--ghost">Nulstil</a>
                <span class="filters-bar__count">
                    <?= count($cars) ?> af <?= count($all) ?> biler
                </span>
            </div>
        </form>

        <?php if (empty($cars)): ?>
            <div class="empty-state">
                <h3>Ingen biler matcher dine filtre</h3>
                <p>Prøv at fjerne et eller flere kriterier — eller <a href="kontakt.html">skriv til os</a>, så finder vi den rigtige.</p>
            </div>
        <?php else: ?>
            <div class="cars">
                <?php foreach ($cars as $car):
                    $thumb = $car['thumbs'][0] ?? $car['images'][0] ?? '';
                    $detailUrl = 'bil.php?slug=' . urlencode($car['slug']);
                ?>
                    <article class="car">
                        <a class="car__media" href="<?= ob_e($detailUrl) ?>" aria-label="<?= ob_e($car['title']) ?>">
                            <?php if ($thumb): ?>
                                <img src="<?= ob_e($thumb) ?>" alt="<?= ob_e($car['title']) ?>" loading="lazy">
                            <?php endif; ?>
                            <?php if (!empty($car['tag'])): ?>
                                <span class="car__tag"><?= ob_e($car['tag']) ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="car__body">
                            <h3 class="car__title"><a href="<?= ob_e($detailUrl) ?>"><?= ob_e($car['title']) ?></a></h3>
                            <div class="car__sub"><?= ob_e($car['variant'] ?? '') ?></div>
                            <div class="car__specs">
                                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg><?= $car['year'] ?? '–' ?><?= !empty($car['month']) ? '/' . str_pad((string)$car['month'], 2, '0', STR_PAD_LEFT) : '' ?></span>
                                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg><?= ob_e(ob_format_km($car['km'] ?? null)) ?></span>
                                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 22V8l9-6 9 6v14"/><path d="M9 22v-8h6v8"/></svg><?= ob_e($car['fuel'] ?? '–') ?></span>
                                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg><?= ob_e($car['gearbox'] ?? '–') ?></span>
                            </div>
                            <div class="car__foot">
                                <div class="car__price"><?= ob_e(ob_format_kr($car['price'] ?? null)) ?></div>
                                <a href="<?= ob_e($detailUrl) ?>" class="btn btn--primary">Se bil</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <p style="text-align:center;color:var(--color-muted);margin-top:2.5rem">
            Kan du ikke finde det rette? <a href="kontakt.html">Skriv til os</a> — vi hjælper gerne med at finde din næste bil.
        </p>
    </div>
</section>

<?php
ob_render_footer();
ob_render_foot_scripts();
