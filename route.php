<?php
include "includes/koneksi.php";
include "includes/header.php";
include "includes/navbar.php";

$page = $_GET['page'] ?? 'home';

$routes = [
    // Public
    'home' => 'pages/public/landing.php',
    // 'login' => 'pages/public/login.php',
    // 'logout' => 'pages/public/logout.php',

    // Komentar
    'komentar' => 'pages/komentar/index.php',
    'komentar-add' => 'pages/komentar/tambah.php',
    'komentar-update' => 'pages/komentar/update.php',
    'komentar-delete' => 'pages/komentar/hapus.php',

    // Tujuan
    'tujuan' => 'pages/tujuan/index.php',
    'tujuan-add' => 'pages/tujuan/tambah.php',
    'tujuan-update' => 'pages/tujuan/update.php',
    'tujuan-delete' => 'pages/tujuan/hapus.php',
];

// Periksa apakah route tersedia
if (array_key_exists($page, $routes)) {
    include $routes[$page];
} else {
    echo "<h1 class=\"d-flex justify-content-center align-items-center flex-column min-vh-100 \">404 - Halaman tidak ditemukan</h1>";
}

include "includes/footer.php";