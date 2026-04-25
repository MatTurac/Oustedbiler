<?php
require_once __DIR__ . '/includes/cars.php';
require_once __DIR__ . '/includes/layout.php';

$slug = $_GET['slug'] ?? '';
$car = $slug ? ob_find_car_by_slug($slug) : null;

if (!$car) {
    http_response_code(404);
    ob_render_head('Bilen blev ikke fundet — Ousted Biler');
    ob_render_topbar();
    ob_render_header('biler');
    ?>
    <section class="page-head">
        <div class="container">
            <div class="page-head__crumbs"><a href="biler.php">Biler til salg</a></div>
            <h1>Bilen blev ikke fundet</h1>
            <p>Den bil du leder efter er muligvis solgt eller fjernet. Se hele udvalget herunder.</p>
        </div>
    </section>
    <section class="section">
        <div class="container" style="text-align:center">
            <a href="biler.php" class="btn btn--primary btn--lg">Se alle biler</a>
        </div>
    </section>
    <?php
    ob_render_footer();
    ob_render_foot_scripts();
    exit;
}

$title = trim(($car['title'] ?? '') . ' ' . ($car['variant'] ?? ''));
$desc  = $car['description'] ?? ($title . ' — ' . ob_format_kr($car['price']));

$images = $car['images'] ?? [];
$thumbs = $car['thumbs'] ?? $images;
$mainImage = $images[0] ?? '';

ob_render_head($title . ' — Ousted Biler', $desc);
ob_render_topbar();
ob_render_header('biler');
?>

<section class="page-head">
    <div class="container">
        <div class="page-head__crumbs">
            <a href="index.php">Forside</a> &nbsp;/&nbsp;
            <a href="biler.php">Biler til salg</a> &nbsp;/&nbsp;
            <?= ob_e($title) ?>
        </div>
        <h1><?= ob_e($title) ?></h1>
        <?php if (!empty($car['variant'])): ?>
            <p><?= ob_e($car['variant']) ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cardetail">
            <div class="cardetail__gallery">
                <?php if ($mainImage): ?>
                    <div class="gallery">
                        <div class="gallery__main">
                            <img id="gallery-main-img" src="<?= ob_e($mainImage) ?>" alt="<?= ob_e($title) ?>">
                            <?php if (!empty($car['tag'])): ?>
                                <span class="car__tag"><?= ob_e($car['tag']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (count($images) > 1): ?>
                            <div class="gallery__thumbs">
                                <?php foreach ($images as $i => $img):
                                    $t = $thumbs[$i] ?? $img;
                                ?>
                                    <button type="button" class="gallery__thumb<?= $i === 0 ? ' is-active' : '' ?>" data-full="<?= ob_e($img) ?>">
                                        <img src="<?= ob_e($t) ?>" alt="Billede <?= $i + 1 ?>" loading="lazy">
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="gallery__main gallery__main--placeholder">
                        <span>Billeder følger</span>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="cardetail__side">
                <div class="cardetail__price"><?= ob_e(ob_format_kr($car['price'])) ?></div>
                <table class="cardetail__specs">
                    <tbody>
                        <?php
                        $rows = [
                            'Mærke'        => $car['brand']    ?? null,
                            'Model'        => $car['model']    ?? null,
                            'Variant'      => $car['variant']  ?? null,
                            'Årgang'       => isset($car['year']) ? ($car['year'] . (!empty($car['month']) ? ' / ' . str_pad((string)$car['month'], 2, '0', STR_PAD_LEFT) : '')) : null,
                            'Kilometerstand' => isset($car['km']) ? ob_format_km($car['km']) : null,
                            'Brændstof'    => $car['fuel']     ?? null,
                            'Gearkasse'    => $car['gearbox']  ?? null,
                            'Hestekræfter' => isset($car['power_hk']) && $car['power_hk'] ? $car['power_hk'] . ' HK' : null,
                            'Karosseri'    => $car['body']     ?? null,
                            'Døre'         => $car['doors']    ?? null,
                            'Farve'        => $car['color']    ?? null,
                        ];
                        foreach ($rows as $label => $value):
                            if ($value === null || $value === '') continue;
                        ?>
                            <tr><th><?= ob_e($label) ?></th><td><?= ob_e((string)$value) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cardetail__cta">
                    <a href="tel:+4560134109" class="btn btn--accent btn--lg">Ring 60 13 41 09</a>
                    <a href="kontakt.html?bil=<?= urlencode($title) ?>" class="btn btn--primary btn--lg">Forhør om denne bil</a>
                    <a href="finansiering.html#beregner" class="btn btn--ghost">Beregn finansiering</a>
                </div>
                <p class="cardetail__location">📍 Hvalsø — kig forbi efter aftale.</p>
            </aside>
        </div>

        <?php if (!empty($car['description'])): ?>
            <div class="cardetail__description">
                <h2>Beskrivelse</h2>
                <p><?= nl2br(ob_e($car['description'])) ?></p>
            </div>
        <?php endif; ?>

        <p style="text-align:center;margin-top:3rem">
            <a href="biler.php" class="btn btn--ghost">← Tilbage til alle biler</a>
        </p>
    </div>
</section>

<?php
ob_render_footer();
ob_render_foot_scripts();
