<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

?>

<aside class="sidebar">
  <div class="logo">
    <img src="../assets/images/LOGO.png" alt="Logo" />

    <h2>E-VOTING</h2>

    <span>Admin Panel</span>
  </div>

  <nav class="sidebar-menu">
    <a
      href="index.php"
      class="<?= $current_page == 'index.php' ? 'active' : ''; ?>"
    >
      <i class="fa-solid fa-house"></i>
      Dashboard
    </a>

    <a
      href="kandidat.php"
      class="<?= $current_page == 'kandidat.php' ? 'active' : ''; ?>"
    >
      <i class="fa-solid fa-users"></i>
      Data Kandidat
    </a>

    <a
      href="pemilih.php"
      class="<?= $current_page == 'pemilih.php' ? 'active' : ''; ?>"
    >
      <i class="fa-solid fa-user-graduate"></i>
      Data Pemilih
    </a>

    <a
  href="setting.php"
  class="<?= $current_page == 'setting.php' ? 'active' : ''; ?>"
>
  <i class="fa-solid fa-gear"></i>
  Pengaturan
</a>

    <a
      href="hasil.php"
      class="<?= $current_page == 'hasil.php' ? 'active' : ''; ?>"
    >
      <i class="fa-solid fa-chart-column"></i>
      Hasil Voting
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="../auth/logout.php" class="logout">
      <i class="fa-solid fa-right-from-bracket"></i>

      Logout
    </a>
  </div>
</aside>
