<?php 
    require_once __DIR__ . '/auth_helpers.php';
    $page = $_GET['page'] ?? 'home'; 
    $action = $_GET['action'] ?? null;
?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="https://instagram.com/ali.ar_ridha" target="_blank">AliArRidha</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">

                <?php if (!is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="index.php?page=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'komentar') ? 'active' : '' ?>" href="index.php?page=komentar">Komentar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'public' && $action == 'login') ? 'active' : '' ?>" href="index.php?page=login">Login</a>
                    </li>
                <?php endif; ?>

                <?php if (is_logged_in() && current_role() === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="index.php?page=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'komentar') ? 'active' : '' ?>" href="index.php?page=komentar">Komentar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'tujuan') ? 'active' : '' ?>" href="index.php?page=tujuan">Tujuan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'public' && $action == 'logout') ? 'active' : '' ?>" href="index.php?page=public&action=logout">Logout</a>
                    </li>
                <?php elseif (is_logged_in() && current_role() === 'pegawai'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="index.php?page=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'komentar') ? 'active' : '' ?>" href="index.php?page=komentar">Komentar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'public' && $action == 'logout') ? 'active' : '' ?>" href="index.php?page=public&action=logout">Logout</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>