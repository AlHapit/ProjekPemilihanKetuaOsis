<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<nav class="mobile-nav">

    <a href="index.php"
       class="<?= $current_page == 'index.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>

    <a href="kandidat.php"
       class="<?= $current_page == 'kandidat.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-user-tie"></i>
        <span>Kandidat</span>
    </a>

    <a href="pemilih.php"
       class="<?= $current_page == 'pemilih.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-users"></i>
        <span>Pemilih</span>
    </a>

    <a href="hasil.php"
       class="<?= $current_page == 'hasil.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-chart-column"></i>
        <span>Hasil</span>
    </a>

    <a href="../auth/logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Keluar</span>
    </a>

</nav>