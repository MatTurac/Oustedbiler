<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cars.php';
ob_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ob_check_csrf($_POST['_csrf'] ?? '')) {
    http_response_code(400);
    exit('Bad request');
}

$id = $_POST['id'] ?? '';
$cars = ob_load_cars();
$kept = [];
$removed = null;
foreach ($cars as $c) {
    if ($c['id'] === $id) {
        $removed = $c;
        continue;
    }
    $kept[] = $c;
}

if ($removed) {
    foreach (($removed['images'] ?? []) as $img) @unlink(OB_ROOT . '/' . $img);
    foreach (($removed['thumbs'] ?? []) as $img) @unlink(OB_ROOT . '/' . $img);
    $carDir = OB_UPLOADS . '/' . $removed['id'];
    if (is_dir($carDir . '/thumbs')) @rmdir($carDir . '/thumbs');
    if (is_dir($carDir)) @rmdir($carDir);
    ob_save_cars($kept);
    $_SESSION['ob_flash'] = ['type' => 'ok', 'msg' => 'Bilen er slettet.'];
} else {
    $_SESSION['ob_flash'] = ['type' => 'err', 'msg' => 'Bilen blev ikke fundet.'];
}

header('Location: index.php');
