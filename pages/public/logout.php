<?php
// pages/public/logout.php
require_once __DIR__ . '/../../includes/auth_helpers.php';

// Lakukan logout
auth_logout();

// Redirect ke halaman login lewat front controller
header('Location: index.php?page=login');
exit;
?>
