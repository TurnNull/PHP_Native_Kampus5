<?php 
    $page = $_GET['page'] ?? 'home'; 
?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="https://instagram.com/ali.ar_ridha" target="_blank">AliArRidha</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="route.php?page=home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page == 'komentar') ? 'active' : '' ?>" href="route.php?page=komentar">Komentar</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page == 'tujuan') ? 'active' : '' ?>" href="route.php?page=tujuan">Tujuan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page == 'test') ? 'active' : '' ?>" href="route.php?page=test">Test</a>
                </li>

            </ul>
        </div>
    </div>
</nav>