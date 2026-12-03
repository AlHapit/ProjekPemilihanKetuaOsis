<?php

session_start();

require '../config/database.php';

$setting = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM voting_settings LIMIT 1"
    )
);

$status_voting = $setting['status'] ?? 'tutup';

$total_suara = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM votes"
    )
);

$total_suara = $total_suara['total'];

$kandidat = mysqli_query(
    $conn,
    "SELECT
        c.*,
        COUNT(v.id) AS jumlah_suara
    FROM candidates c
    LEFT JOIN votes v
        ON c.id = v.candidate_id
    WHERE c.status = 'aktif'
    GROUP BY c.id
    ORDER BY c.nomor_urut ASC
    LIMIT 3"
);

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard E-Voting</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/dashboard.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css" />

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

        <!-- HERO -->
        <section class="hero">
          <div class="hero-content">
            <?php if($status_voting == 'aktif') : ?>

<span class="badge">
  🟢 Voting Aktif
</span>

<?php else : ?>

<span class="badge badge-close">
  🔴 Voting Ditutup
</span>

<?php endif; ?>

            <h2>
              Pemilihan Ketua OSIS
              <br />
              <span class="highlight"> Periode 2025 / 2026 </span>
            </h2>

            <p>Gunakan hak suaramu sebelum masa voting berakhir.</p>

            <div class="hero-buttons">
              <a href="calon.php" class="btn-outline">
                <i class="fa-solid fa-users"></i>
                Lihat Kandidat
              </a>

              <a href="pilih.php" class="btn-primary">
                <i class="fa-solid fa-check-to-slot"></i>
                Vote Sekarang
              </a>
            </div>
          </div>
        </section>

        <!-- STEP VOTING -->
        <section class="progress">
          <div class="card">
            <div class="number">
              <i class="fa-solid fa-users"></i>
            </div>

            <h3>Lihat Kandidat</h3>

            <p>Pelajari profil, visi dan misi kandidat Ketua OSIS.</p>
          </div>

          <div class="card">
            <div class="number">
              <i class="fa-solid fa-check-to-slot"></i>
            </div>

            <h3>Pilih Kandidat</h3>

            <p>Gunakan hak suaramu untuk memilih kandidat terbaik.</p>
          </div>

          <div class="card">
            <div class="number">
              <i class="fa-solid fa-circle-check"></i>
            </div>

            <h3>Status Voting</h3>

            <p>Pastikan suaramu berhasil direkam oleh sistem.</p>
          </div>
        </section>

        <!-- KANDIDAT -->
        <section class="candidate">
          <div class="section-title">
            <h2>Kandidat Ketua OSIS</h2>

            <a href="calon.php"> Lihat Semua → </a>
          </div>

          <div class="candidate-grid dashboard-mobile-candidate">

<?php while($row = mysqli_fetch_assoc($kandidat)) : ?>
  <?php

$persen = 0;

if ($total_suara > 0) {
    $persen = round(
        ($row['jumlah_suara'] / $total_suara) * 100
    );
}

?>

    <div class="candidate-card">

        <span class="candidate-number">
            <?= str_pad($row['nomor_urut'], 2, '0', STR_PAD_LEFT); ?>
        </span>

        <img
            src="../assets/images/<?= $row['foto']; ?>"
            alt="<?= htmlspecialchars($row['nama']); ?>"
        >

        <h3><?= htmlspecialchars($row['nama']); ?></h3>

        <span class="candidate-class">
  <?= htmlspecialchars($row['kelas']); ?>
</span>

<div class="candidate-percent">
    <?= $persen; ?>% Suara
</div>

        <a href="calon.php">
            Detail Profil
        </a>

    </div>

<?php endwhile; ?>

</div>
          </div>
        </section>
      </main>
    </div>
    <?php include '../includes/mobile-nav.php'; ?>
  </body>
</html>
