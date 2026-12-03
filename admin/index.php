<?php

session_start();

require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$page_title = "Dashboard Admin";

/* Statistik */

$total_kandidat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM candidates")
);

$total_pemilih = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'"
    )
);

$sudah_memilih = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'
         AND sudah_memilih=1"
    )
);

$belum_memilih = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'
         AND sudah_memilih=0"
    )
);

$total_siswa = $total_pemilih['total'];
$total_vote  = $sudah_memilih['total'];

$persentase = 0;

if ($total_siswa >
0) { $persentase = round(($total_vote / $total_siswa) * 100); } $ranking =
mysqli_query( $conn, "SELECT candidates.nama, candidates.nomor_urut,
COUNT(votes.id) AS total_suara FROM candidates LEFT JOIN votes ON candidates.id
= votes.candidate_id GROUP BY candidates.id ORDER BY total_suara DESC" ); ?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/index.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css">
    <link rel="stylesheet" href="../assets/css/admin-index-mobile.css">

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
  </head>

  <body>
    <div class="container">
      <?php include '../includes/admind-sidebar.php'; ?>

      <main class="content">
        <?php include '../includes/admind-navbar.php'; ?>

        <div class="dashboard-grid">
          <div class="stat-card">
            <i class="fa-solid fa-users"></i>

            <div>
              <h3>Total Kandidat</h3>
              <span><?= $total_kandidat['total']; ?></span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-user-graduate"></i>

            <div>
              <h3>Total Pemilih</h3>
              <span><?= $total_pemilih['total']; ?></span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-check-circle"></i>

            <div>
              <h3>Sudah Vote</h3>
              <span><?= $sudah_memilih['total']; ?></span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-clock"></i>

            <div>
              <h3>Belum Vote</h3>
              <span><?= $belum_memilih['total']; ?></span>
            </div>
          </div>
        </div>

        <div class="dashboard-row">

          <div class="progress-card">
    <h2>Progress Voting</h2>

    <div class="chart-container">
        <canvas id="votingChart"></canvas>

        <div class="chart-center">
            <?= $persentase; ?>%
        </div>
    </div>

    <div class="vote-stats">
        <div class="vote-item">
            <h3><?= $sudah_memilih['total']; ?></h3>
            <span>Sudah Vote</span>
        </div>

        <div class="vote-item">
            <h3><?= $belum_memilih['total']; ?></h3>
            <span>Belum Vote</span>
        </div>
    </div>

    <p>
        <?= $sudah_memilih['total']; ?>
        dari
        <?= $total_siswa; ?>
        siswa telah melakukan voting
    </p>
</div>
        </div>

        <div class="bottom-grid">
          <div class="ranking-card">
            <h2>Ranking Kandidat</h2>

            <?php while ($row = mysqli_fetch_assoc($ranking)) : ?>

            <div class="ranking-item">
              <div>
                <strong> Kandidat <?= $row['nomor_urut']; ?> </strong>

                <p><?= htmlspecialchars($row['nama']); ?></p>
              </div>

              <span> <?= $row['total_suara']; ?> suara </span>
            </div>

            <?php endwhile; ?>
          </div>

          <div class="quick-actions">
            <h2>Aksi Cepat</h2>

            <a href="kandidat.php">
              <i class="fa-solid fa-user-plus"></i>

              <span>Tambah Kandidat</span>
            </a>

            <a href="pemilih.php">
              <i class="fa-solid fa-users"></i>

              <span>Kelola Pemilih</span>
            </a>

            <a href="hasil.php">
              <i class="fa-solid fa-chart-column"></i>

              <span>Lihat Hasil Voting</span>
            </a>

            <a href="export_hasil.php">
              <i class="fa-solid fa-file-pdf"></i>

              <span>Export Laporan</span>
            </a>
          </div>
        </div>
      </main>
    </div>
    <?php include '../includes/admin-mobile-nav.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const sudahVote = <?= $sudah_memilih['total']; ?>;
const belumVote = <?= $belum_memilih['total']; ?>;
</script>

<script src="../assets/js/pages/index.js"></script>
  </body>
</html>
