<?php
// Front Controller: konsolidasi routing + auth di sini
ob_start();

require_once __DIR__ . '/includes/koneksi.php';
require_once __DIR__ . '/includes/auth_helpers.php';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';

$page = $_GET['page'] ?? null;
$action = $_GET['action'] ?? null;

$routes = [
	// Public
	'home' => 'pages/public/landing.php',
	'login' => 'pages/public/login.php',
	'logout' => 'pages/public/logout.php',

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

// Proteksi per-seksi
$adminNamed = ['tujuan','tujuan-add','tujuan-update','tujuan-delete'];
$adminGenericPages = ['tujuan'];

// Helper untuk halaman terlindungi
$isPublicNamed = function($p) {
	// Izinkan akses publik untuk komentar (lihat + tambah) dan halaman umum
	return in_array($p, ['home','login','logout','komentar','komentar-add'], true);
};

// Generic page/action
if ($page !== null && $action !== null) {
	$path = __DIR__ . "/pages/{$page}/{$action}.php";
	if (file_exists($path)) {
		// Halaman publik: tidak perlu auth_check
		$publicGeneric = ($page === 'public') || ($page === 'komentar' && in_array($action, ['tambah_form','tambah'], true));
		if (!$publicGeneric) {
			require_once __DIR__ . '/includes/auth_check.php';
		}
		if (in_array($page, $adminGenericPages, true)) {
			auth_require_role(['admin']);
		}
		if ($page === 'komentar' && $action === 'hapus' && current_role() !== 'admin') {
			auth_deny('Hanya admin yang boleh menghapus komentar.');
		}
		include $path;
	} else {
		echo '<h1 class="d-flex justify-content-center align-items-center flex-column min-vh-100">404 - Halaman tidak ditemukan</h1>';
	}
}
// Named routes
elseif ($page !== null && array_key_exists($page, $routes)) {
	if (!$isPublicNamed($page)) {
		require_once __DIR__ . '/includes/auth_check.php';
	}
	foreach ($adminNamed as $adminPrefix) {
		if (str_starts_with($page, $adminPrefix) && current_role() !== 'admin') {
			auth_deny('Akses tujuan hanya untuk admin.');
		}
	}
	if ($page === 'komentar-delete' && current_role() !== 'admin') {
		auth_deny('Hanya admin yang boleh menghapus komentar.');
	}
	include __DIR__ . '/' . $routes[$page];
}
// Default
else {
	include __DIR__ . '/pages/public/landing.php';
}

include __DIR__ . '/includes/footer.php';
ob_end_flush();
?>