<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cars.php';
ob_require_admin();

$id = $_REQUEST['id'] ?? '';
$existing = $id ? ob_find_car_by_id($id) : null;
$errors = [];
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ob_check_csrf($_POST['_csrf'] ?? '')) {
        $errors[] = 'Sessionen udløb — prøv igen.';
    } else {
        $action = $_POST['action'] ?? 'save';

        if ($action === 'delete-image' && $existing) {
            $rel = $_POST['image'] ?? '';
            if ($rel) {
                ob_delete_image_from_car($existing, $rel);
                $cars = ob_load_cars();
                foreach ($cars as &$c) {
                    if ($c['id'] === $existing['id']) {
                        $c = $existing;
                        $c['updated'] = date('c');
                        break;
                    }
                }
                unset($c);
                ob_save_cars($cars);
                $existing = ob_find_car_by_id($existing['id']);
                $flash = ['type' => 'ok', 'msg' => 'Billede fjernet.'];
            }
        } else {
            [$car, $errors] = ob_make_car_from_input($_POST, $existing);

            // Handle image uploads (multiple).
            if (empty($errors) && !empty($_FILES['images']['name'][0])) {
                $count = count($_FILES['images']['name']);
                for ($i = 0; $i < $count; $i++) {
                    if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                    if ($_FILES['images']['size'][$i] > OB_MAX_UPLOAD_BYTES) {
                        $errors[] = 'Et billede var større end ' . (OB_MAX_UPLOAD_BYTES / 1024 / 1024) . ' MB og blev sprunget over.';
                        continue;
                    }
                    $saved = ob_save_uploaded_image(
                        $_FILES['images']['tmp_name'][$i],
                        $_FILES['images']['name'][$i],
                        $car['id']
                    );
                    if ($saved) {
                        $car['images'][] = $saved[0];
                        $car['thumbs'][] = $saved[1];
                    } else {
                        $errors[] = 'Et billede kunne ikke gemmes (kontroller filtype/størrelse).';
                    }
                }
            }

            if (empty($errors)) {
                $cars = ob_load_cars();
                $foundIdx = -1;
                foreach ($cars as $i => $c) {
                    if ($c['id'] === $car['id']) { $foundIdx = $i; break; }
                }
                if ($foundIdx >= 0) {
                    $cars[$foundIdx] = $car;
                } else {
                    $cars[] = $car;
                }
                ob_save_cars($cars);
                $_SESSION['ob_flash'] = [
                    'type' => 'ok',
                    'msg'  => $foundIdx >= 0 ? 'Bil opdateret.' : 'Ny bil oprettet.',
                ];
                header('Location: car-edit.php?id=' . urlencode($car['id']));
                exit;
            }

            $existing = $car; // re-display submitted data
        }
    }
}

$csrf = ob_csrf_token();

$v = function ($k, $fallback = '') use ($existing) {
    $val = $existing[$k] ?? $fallback;
    if (is_array($val)) return implode(', ', $val);
    return $val ?? '';
};

$is_new = empty($existing['id']);
?>
<!doctype html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $is_new ? 'Ny bil' : 'Rediger bil' ?> — Ousted Biler admin</title>
<link rel="stylesheet" href="../css/styles.css">
</head>
<body class="admin-body">

<header class="admin-bar">
    <div class="admin-bar__brand">
        <span class="brand__mark">OB</span>
        <span><strong>Ousted Biler</strong> — admin</span>
    </div>
    <nav class="admin-bar__nav">
        <a href="index.php">← Til oversigt</a>
        <a href="logout.php">Log ud</a>
    </nav>
</header>

<main class="admin-main">
    <h1><?= $is_new ? 'Tilføj ny bil' : 'Rediger bil' ?></h1>

    <?php if ($flash): ?>
        <div class="alert alert--<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert alert--err">
            <strong>Ret venligst følgende:</strong>
            <ul style="margin:.4rem 0 0 1.2rem"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <?php if (!$is_new): ?><input type="hidden" name="id" value="<?= htmlspecialchars($existing['id']) ?>"><?php endif; ?>

        <fieldset>
            <legend>Bilens grunddata</legend>
            <div class="admin-grid">
                <div class="form__row"><label>Mærke *</label><input name="brand" required value="<?= htmlspecialchars($v('brand')) ?>"></div>
                <div class="form__row"><label>Model *</label><input name="model" required value="<?= htmlspecialchars($v('model')) ?>"></div>
                <div class="form__row"><label>Variant</label><input name="variant" value="<?= htmlspecialchars($v('variant')) ?>" placeholder="fx 1,5 TSI Highline"></div>
                <div class="form__row"><label>Årgang *</label><input name="year" type="number" required min="1950" max="<?= (int)date('Y') + 1 ?>" value="<?= htmlspecialchars((string)$v('year')) ?>"></div>
                <div class="form__row"><label>Måned</label><input name="month" type="number" min="1" max="12" value="<?= htmlspecialchars((string)$v('month')) ?>"></div>
                <div class="form__row"><label>Kilometer</label><input name="km" type="number" min="0" value="<?= htmlspecialchars((string)$v('km')) ?>"></div>
                <div class="form__row"><label>Pris (kr.) *</label><input name="price" type="number" required min="0" value="<?= htmlspecialchars((string)$v('price')) ?>"></div>
                <div class="form__row"><label>Brændstof *</label>
                    <select name="fuel" required>
                        <?php $fuel = $v('fuel'); foreach (['Benzin','Diesel','Hybrid','El','Plug-in hybrid','Gas','Andet'] as $opt): ?>
                            <option<?= $fuel === $opt ? ' selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form__row"><label>Gearkasse *</label>
                    <select name="gearbox" required>
                        <?php $gb = $v('gearbox'); foreach (['Manuel','Automatik','Tiptronic'] as $opt): ?>
                            <option<?= $gb === $opt ? ' selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form__row"><label>HK</label><input name="power_hk" type="number" min="0" value="<?= htmlspecialchars((string)$v('power_hk')) ?>"></div>
                <div class="form__row"><label>Karosseri</label>
                    <select name="body">
                        <?php $body = $v('body'); foreach (['','Hatchback','Sedan','Stationcar','SUV','MPV','Coupe','Cabriolet','Pickup','Andet'] as $opt): ?>
                            <option<?= $body === $opt ? ' selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form__row"><label>Døre</label><input name="doors" type="number" min="0" max="9" value="<?= htmlspecialchars((string)$v('doors')) ?>"></div>
                <div class="form__row"><label>Farve</label><input name="color" value="<?= htmlspecialchars($v('color')) ?>"></div>
                <div class="form__row"><label>Tag (badge)</label><input name="tag" value="<?= htmlspecialchars($v('tag')) ?>" placeholder="fx Klargjort, Hybrid, Lav km"></div>
                <div class="form__row"><label>Kategorier (kommasep.)</label><input name="category" value="<?= htmlspecialchars($v('category')) ?>" placeholder="familie, dagligdag"></div>
            </div>
            <div class="form__row">
                <label>Beskrivelse</label>
                <textarea name="description" rows="5" placeholder="Skriv lidt om bilen — udstyr, tilstand, eventuel service…"><?= htmlspecialchars($v('description')) ?></textarea>
            </div>
        </fieldset>

        <fieldset>
            <legend>Billeder</legend>
            <?php if (!empty($existing['images'])): ?>
                <div class="admin-images">
                    <?php foreach ($existing['images'] as $i => $img):
                        $t = $existing['thumbs'][$i] ?? $img;
                    ?>
                        <div class="admin-image">
                            <img src="../<?= htmlspecialchars($t) ?>" alt="">
                            <form method="post" onsubmit="return confirm('Slet billede?');">
                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
                                <input type="hidden" name="action" value="delete-image">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($existing['id']) ?>">
                                <input type="hidden" name="image" value="<?= htmlspecialchars($img) ?>">
                                <button type="submit" class="btn btn--danger btn--sm">Slet</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color:var(--color-muted)">Ingen billeder endnu — upload nogle nedenfor.</p>
            <?php endif; ?>

            <div class="form__row">
                <label for="images">Tilføj billeder (jpg/png/webp, op til <?= (int)(OB_MAX_UPLOAD_BYTES / 1024 / 1024) ?> MB)</label>
                <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
            </div>
        </fieldset>

        <div class="admin-form__actions">
            <button type="submit" class="btn btn--primary btn--lg"><?= $is_new ? 'Opret bil' : 'Gem ændringer' ?></button>
            <a href="index.php" class="btn btn--ghost">Annullér</a>
        </div>
    </form>
</main>

</body>
</html>
