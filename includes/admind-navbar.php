<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<header class="header">

    <div class="header-left">

        <h1><?= $page_title ?? 'Dashboard Admin'; ?></h1>

        <p>
            Sistem Pemilihan Ketua OSIS
        </p>

    </div>

    <div class="user">

        <img
            src="../assets/images/PROFIL.png"
            alt="Admin"
        >

        <div class="user-info">

            <h4>
                <?= $_SESSION['nama'] ?? 'Administrator'; ?>
            </h4>

            <span>
                Admin
            </span>

        </div>

    </div>

</header>