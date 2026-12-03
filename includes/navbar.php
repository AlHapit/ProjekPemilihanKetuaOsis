<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<header class="header">
  <div>
    <h1><?= $page_title ?? 'Dashboard'; ?></h1>

    <p>Pemilihan Ketua OSIS 2025 / 2026</p>
  </div>

  <div class="user">
    <img src="../assets/images/PROFIL.png" alt="Profil" />

    <div class="user-info">
      <h4><?= $_SESSION['nama'] ?? 'Siswa'; ?></h4>

      <span> <?= $_SESSION['kelas'] ?? 'Belum Ada Kelas'; ?> </span>
    </div>
  </div>
</header>
