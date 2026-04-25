<?php
require_once __DIR__ . '/../includes/auth.php';
ob_require_admin();

$admin = ob_load_admin();
$err = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ob_check_csrf($_POST['_csrf'] ?? '')) {
        $err = 'Sessionen udløb — prøv igen.';
    } else {
        $current = (string)($_POST['current'] ?? '');
        $new1 = (string)($_POST['new1'] ?? '');
        $new2 = (string)($_POST['new2'] ?? '');
        $newUser = trim((string)($_POST['username'] ?? $admin['username']));

        if (!password_verify($current, $admin['password'])) {
            $err = 'Den nuværende adgangskode er forkert.';
        } elseif ($new1 !== '' && strlen($new1) < 8) {
            $err = 'Ny adgangskode skal være mindst 8 tegn.';
        } elseif ($new1 !== $new2) {
            $err = 'De to nye adgangskoder er ikke ens.';
        } elseif ($newUser === '') {
            $err = 'Brugernavn må ikke være tomt.';
        } else {
            $admin['username'] = $newUser;
            if ($new1 !== '') {
                $admin['password'] = password_hash($new1, PASSWORD_BCRYPT);
            }
            ob_save_admin($admin);
            $_SESSION['ob_admin'] = $admin['username'];
            $ok = 'Konto opdateret.';
        }
    }
}

$csrf = ob_csrf_token();
?>
<!doctype html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Konto — Ousted Biler admin</title>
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

<main class="admin-main" style="max-width:560px">
    <h1>Konto</h1>
    <p>Skift brugernavn eller adgangskode. Lad nye-adgangskode-felter være tomme hvis du kun ændrer brugernavn.</p>

    <?php if ($err): ?><div class="alert alert--err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="alert alert--ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

    <form method="post" class="form">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="form__row">
            <label>Brugernavn</label>
            <input name="username" required value="<?= htmlspecialchars($admin['username'] ?? '') ?>">
        </div>
        <div class="form__row">
            <label>Nuværende adgangskode</label>
            <input name="current" type="password" autocomplete="current-password" required>
        </div>
        <div class="form__row">
            <label>Ny adgangskode (min. 8 tegn)</label>
            <input name="new1" type="password" autocomplete="new-password">
        </div>
        <div class="form__row">
            <label>Gentag ny adgangskode</label>
            <input name="new2" type="password" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn--primary btn--lg">Gem</button>
    </form>
</main>

</body>
</html>
