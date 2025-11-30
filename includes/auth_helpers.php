<?php 
// includes/auth_helpers.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// set cookies params
function auth_start() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Simpan indo user setelah login sukses
function auth_login_user($userRow) {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $userRow['id'],
        'username' => $userRow['username'],
        'role' => $userRow['role'],
        'fullname' => $userRow['fullname'] ?? ""
    ];
    $_SESSION['last_activity'] = time();
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? "";
}

// cek user sudah login atau belum
function is_logged_in() {
    return isset($_SESSION['user']['username']);
}

// ambil role user
function current_role() {
    return $_SESSION['user']['role'] ?? null;
}

// ambil username
function current_user() {
    return $_SESSION['user'] ?? null;
}

// logout user
function auth_logout() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function auth_require_role(array $roles) {
    $role = current_role();
    if (!in_array($role, $roles, true)) {
        header('HTTP/1.1 403 Forbidden');
        echo '<h2>Akses ditolak.</h2>';
        exit;
    }
}

function auth_deny($message = 'Akses ditolak.') {
    header('HTTP/1.1 403 Forbidden');
    echo '<h2>'.htmlspecialchars($message).'</h2>';
    exit;
}