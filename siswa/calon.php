<?php

session_start();

require '../config/database.php';

$page_title = "Kandidat";

$query = mysqli_query(
    $conn,
    "SELECT * FROM candidates WHERE status='aktif' ORDER BY nomor_urut ASC"
);

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Melihat Calon</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/calon.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css" />
    <link rel="stylesheet" href="../assets/css/calon-mobile.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
  </head>

  <body>
    <div class="container">
      <!-- SIDEBAR -->
      <?php include '../includes/sidebar.php'; ?>

      <!-- CONTENT -->
      <main class="content">
        <!-- NAVBAR -->
        <?php include '../includes/navbar.php'; ?>

        <section class="candidate-section">
          <div class="section-header">
            <h2>Melihat Calon Ketua OSIS</h2>

            <p>
              Berikut adalah calon Ketua OSIS periode 2025 / 2026. Pelajari
              profil, visi, dan misi mereka sebelum memberikan suara.
            </p>
          </div>

          <div class="candidate-grid">
            <?php while ($candidate = mysqli_fetch_assoc($query)) : ?>

            <div class="candidate-card">
              <div class="candidate-number">
                <?= $candidate['nomor_urut']; ?>
              </div>

              <img
                src="../assets/images/<?= $candidate['foto']; ?>"
                alt="<?= $candidate['nama']; ?>"
                class="candidate-image"
              />

              <div class="candidate-content">
                <h3><?= htmlspecialchars($candidate['nama']); ?></h3>

                <span class="candidate-class">
                  <?= htmlspecialchars($candidate['kelas']); ?>
                </span>

                <div class="candidate-info">
                  <h4>Visi</h4>

                  <p><?= htmlspecialchars($candidate['visi']); ?></p>
                </div>

                <div class="candidate-info">
                  <h4>Misi</h4>

                  <p><?= htmlspecialchars($candidate['misi']); ?></p>
                </div>
              </div>
            </div>

            <?php endwhile; ?>
          </div>

          <div class="next-step">
            <div class="next-icon">
              <i class="fa-solid fa-circle-info"></i>
            </div>

            <div class="next-content">
              <h3>
                Setelah melihat profil kandidat, lanjutkan ke tahap memilih
                kandidat
              </h3>

              <p>
                Pastikan Anda sudah memahami visi dan misi mereka sebelum
                memberikan suara.
              </p>
            </div>

            <a href="pilih.php" class="next-btn">
              <span>Lanjut Memilih</span>

              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </section>
      </main>
    </div>
    <?php include '../includes/mobile-nav.php'; ?>
  </body>
</html>
