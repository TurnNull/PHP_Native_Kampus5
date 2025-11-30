<?php
// includes/auth_check.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth_helpers.php';

// pastikan login
if (!is_logged_in()) {
    header("Location: index.php?page=login");
    exit();
}

// idle timeout 30 menit
$timeout_duration = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    auth_logout();
    header("Location: index.php?page=login&message=Session%20expired.%20Please%20log%20in%20again.");
    exit();
}
$_SESSION['last_activity'] = time();

// cek user agent
if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? "")) {
    auth_logout();
    header("Location: index.php?page=login&message=Session%20invalid.%20Please%20log%20in%20again.");
    exit();
}