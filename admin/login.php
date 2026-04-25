<?php
require_once __DIR__ . '/../includes/auth.php';

if (ob_is_admin()) {
    header('Location: index.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ob_check_csrf($_POST['_csrf'] ?? '')) {
        $err = 'Sessionen udløb — prøv igen.';
    } else {
        $u = trim($_POST['username'] ?? '');
        $p = (string)($_POST['password'] ?? '');
        if (ob_login($u, $p)) {
            header('Location: index.php');
            exit;
        }
        $err = 'Forkert brugernavn eller adgangskode.';
        usleep(700000); // dampen brute-force
    }
}
$csrf = ob_csrf_token();
?>
<!doctype html>
<html lang="da">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — Ousted Biler admin</title>
<link rel="stylesheet" href="../css/styles.css">
</head>
<body class="admin-body admin-body--center">

<main class="admin-login">
    <a href="../index.html" class="brand" style="justify-content:center;margin-bottom:1.5rem">
        <span class="brand__mark">OB</span>
        <span class="brand__text">
            <span class="brand__name">Ousted Biler</span>
            <span class="brand__tag">Admin</span>
        </span>
    </a>

    <h1 style="text-align:center;font-size:1.4rem;margin-bottom:1.5rem">Log ind</h1>

    <?php if ($err): ?>
        <div class="alert alert--err"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="form__row">
            <label for="u">Brugernavn</label>
            <input id="u" name="username" type="text" autocomplete="username" required autofocus>
        </div>
        <div class="form__row">
            <label for="p">Adgangskode</label>
            <input id="p" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn--primary btn--lg">Log ind</button>
    </form>

    <p style="margin-top:1.5rem;text-align:center;font-size:.85rem;color:var(--color-muted)">
        <a href="../index.html">← Tilbage til hjemmesiden</a>
    </p>
</main>

</body>
</html>
