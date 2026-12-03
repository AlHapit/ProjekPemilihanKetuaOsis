<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<nav class="mobile-nav">

    <a href="dashboard.php"
       class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>

    <a href="calon.php"
       class="<?= $current_page == 'calon.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i>
        <span>Calon</span>
    </a>

    <a href="pilih.php"
       class="<?= $current_page == 'pilih.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-check-to-slot"></i>
        <span>Vote</span>
    </a>

    <a href="status.php"
       class="<?= $current_page == 'status.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-circle-check"></i>
        <span>Status</span>
    </a>

    <a href="../auth/logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Keluar</span>
    </a>

</nav>