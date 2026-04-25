<?php
require_once __DIR__ . '/config.php';

/**
 * Default admin credentials seeded on first run.
 *
 * The site owner should log in once and change the password from the
 * dashboard. The password is stored as a PHP password_hash() (bcrypt).
 */
const OB_DEFAULT_ADMIN_USER = 'admin';
const OB_DEFAULT_ADMIN_PASS = 'OustedBiler2026!';

function ob_load_admin(): array {
    if (!is_file(OB_ADMIN_DB)) {
        $admin = [
            'username' => OB_DEFAULT_ADMIN_USER,
            'password' => password_hash(OB_DEFAULT_ADMIN_PASS, PASSWORD_BCRYPT),
            'created'  => date('c'),
        ];
        file_put_contents(OB_ADMIN_DB, json_encode($admin, JSON_PRETTY_PRINT));
        @chmod(OB_ADMIN_DB, 0600);
        return $admin;
    }
    $raw = file_get_contents(OB_ADMIN_DB);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function ob_save_admin(array $admin): void {
    file_put_contents(OB_ADMIN_DB, json_encode($admin, JSON_PRETTY_PRINT));
    @chmod(OB_ADMIN_DB, 0600);
}

function ob_login(string $username, string $password): bool {
    $admin = ob_load_admin();
    if (!isset($admin['username'], $admin['password'])) {
        return false;
    }
    if (!hash_equals($admin['username'], $username)) {
        return false;
    }
    if (!password_verify($password, $admin['password'])) {
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['ob_admin'] = $admin['username'];
    $_SESSION['ob_login_at'] = time();
    return true;
}

function ob_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function ob_is_admin(): bool {
    return !empty($_SESSION['ob_admin']);
}

function ob_require_admin(string $login_url = 'login.php'): void {
    if (!ob_is_admin()) {
        header('Location: ' . $login_url);
        exit;
    }
}

function ob_csrf_token(): string {
    if (empty($_SESSION['ob_csrf'])) {
        $_SESSION['ob_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['ob_csrf'];
}

function ob_check_csrf(string $token): bool {
    return !empty($_SESSION['ob_csrf']) && hash_equals($_SESSION['ob_csrf'], $token);
}
