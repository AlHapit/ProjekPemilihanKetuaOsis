<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<aside class="sidebar">

    <div class="logo">

        <img src="../assets/images/LOGO.png" alt="Logo">

        <h2>E-VOTING</h2>

        <span>Ketua OSIS</span>

    </div>

    <nav class="sidebar-menu">

        <a href="dashboard.php"
            class="<?= $current_page == 'dashboard.php' ? 'active' : ''; ?>">

            <i class="fa-solid fa-house"></i>
            Dashboard

        </a>

        <a href="calon.php"
            class="<?= $current_page == 'calon.php' ? 'active' : ''; ?>">

            <i class="fa-solid fa-users"></i>
            Kandidat

        </a>

        <a href="pilih.php"
            class="<?= $current_page == 'pilih.php' ? 'active' : ''; ?>">

            <i class="fa-solid fa-check-to-slot"></i>
            Voting

        </a>

        <a href="status.php"
            class="<?= $current_page == 'status.php' ? 'active' : ''; ?>">

            <i class="fa-solid fa-chart-column"></i>
            Status

        </a>

    </nav>

    <a href="../auth/logout.php" class="logout">

        <i class="fa-solid fa-right-from-bracket"></i>
        Logout

    </a>

</aside>