<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cars.php';
ob_require_admin();

$cars = ob_load_cars();
usort($cars, fn($a, $b) => strcmp($b['updated'] ?? '', $a['updated'] ?? ''));

$flash = $_SESSION['ob_flash'] ?? null;
unset($_SESSION['ob_flash']);
?>
<!doctype html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin — Ousted Biler</title>
<link rel="stylesheet" href="../css/styles.css">
</head>
<body class="admin-body">

<header class="admin-bar">
    <div class="admin-bar__brand">
        <span class="brand__mark">OB</span>
        <span><strong>Ousted Biler</strong> — admin</span>
    </div>
    <nav class="admin-bar__nav">
        <a href="../index.html" target="_blank">Vis hjemmeside</a>
        <a href="account.php">Konto</a>
        <a href="logout.php">Log ud</a>
    </nav>
</header>

<main class="admin-main">
    <div class="admin-head">
        <div>
            <h1>Biler i systemet</h1>
            <p>Du har <strong><?= count($cars) ?></strong> biler oprettet.</p>
        </div>
        <a href="car-edit.php" class="btn btn--accent btn--lg">+ Tilføj bil</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert--<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <?php if (empty($cars)): ?>
        <div class="empty-state">
            <h3>Ingen biler endnu</h3>
            <p>Klik på <strong>Tilføj bil</strong> for at oprette den første.</p>
        </div>
    <?php else: ?>
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>Billede</th>
                        <th>Bil</th>
                        <th>Årgang</th>
                        <th>Km</th>
                        <th>Pris</th>
                        <th>Brændstof</th>
                        <th class="admin-table__actions">Handlinger</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $car):
                        $thumb = $car['thumbs'][0] ?? $car['images'][0] ?? '';
                        $detailUrl = '../bil.php?slug=' . urlencode($car['slug']);
                    ?>
                        <tr>
                            <td>
                                <?php if ($thumb): ?>
                                    <img class="admin-table__thumb" src="../<?= htmlspecialchars($thumb) ?>" alt="">
                                <?php else: ?>
                                    <div class="admin-table__thumb admin-table__thumb--empty">–</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($car['title'] ?? '') ?></strong><br>
                                <span style="color:var(--color-muted);font-size:.85rem"><?= htmlspecialchars($car['variant'] ?? '') ?></span>
                            </td>
                            <td><?= htmlspecialchars((string)($car['year'] ?? '–')) ?></td>
                            <td><?= htmlspecialchars(ob_format_km($car['km'] ?? null)) ?></td>
                            <td><?= htmlspecialchars(ob_format_kr($car['price'] ?? null)) ?></td>
                            <td><?= htmlspecialchars($car['fuel'] ?? '–') ?></td>
                            <td class="admin-table__actions">
                                <a class="btn btn--ghost btn--sm" href="<?= htmlspecialchars($detailUrl) ?>" target="_blank">Vis</a>
                                <a class="btn btn--primary btn--sm" href="car-edit.php?id=<?= urlencode($car['id']) ?>">Rediger</a>
                                <form method="post" action="car-delete.php" style="display:inline" onsubmit="return confirm('Slet <?= htmlspecialchars(addslashes($car['title'] ?? '')) ?>?');">
                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(ob_csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($car['id']) ?>">
                                    <button class="btn btn--danger btn--sm" type="submit">Slet</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
