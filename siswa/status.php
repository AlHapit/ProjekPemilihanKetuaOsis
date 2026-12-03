<?php

session_start();

require '../config/database.php';

$page_title = "Status";

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "
    SELECT
        c.nomor_urut,
        c.nama,
        c.kelas,
        c.foto,
        v.voted_at
    FROM votes v
    JOIN candidates c
        ON v.candidate_id = c.id
    WHERE v.user_id = '$user_id'
    LIMIT 1
"
);

$voting = mysqli_fetch_assoc($query);

$sudah_memilih = $voting ? true : false;

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Status Voting</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/status.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css" />
    <link rel="stylesheet" href="../assets/css/status-mobile.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
  </head>

  <body>
    <div class="container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="content">
        <?php include '../includes/navbar.php'; ?>

        <section class="status-section">
          <div class="section-header">
            <h2>Status Voting</h2>
            <p>Berikut adalah status voting Anda pada Pemilihan Ketua OSIS.</p>
          </div>

          <?php if ($sudah_memilih): ?>

          <div class="success-card">
            <div class="success-icon">
              <i class="fas fa-check"></i>
            </div>

            <div class="success-content">
              <h3>Terima Kasih!</h3>

              <h4>Suara Anda Berhasil Direkam.</h4>

              <p>
                Partisipasi Anda sangat berarti dalam mendukung pemilihan Ketua
                OSIS yang jujur dan demokratis.
              </p>
            </div>
          </div>

          <div class="status-grid">
            <div class="detail-card">
              <h3>Rincian Voting Anda</h3>

              <div class="detail-list">
                <div class="detail-item">
                  <div class="detail-icon">
                    <i class="fas fa-check-circle"></i>
                  </div>

                  <div class="detail-content">
                    <span>Status Voting</span>
                    <strong>Sudah Memilih</strong>
                  </div>
                </div>

                <div class="detail-item">
                  <div class="detail-icon">
                    <i class="fas fa-user"></i>
                  </div>

                  <div class="detail-content">
                    <span>Kandidat yang Dipilih</span>
                    <strong> <?= htmlspecialchars($voting['nama']) ?> </strong>
                  </div>
                </div>

                <div class="detail-item">
                  <div class="detail-icon">
                    <i class="fas fa-calendar-alt"></i>
                  </div>

                  <div class="detail-content">
                    <span>Waktu Pemilihan</span>

                    <strong>
                      <?= date('d F Y H:i', strtotime($voting['voted_at'])) ?>
                      WIB
                    </strong>
                  </div>
                </div>
              </div>
            </div>

            <div class="info-card">
              <h3>Informasi Penting</h3>

              <div class="info-list">
                <div class="info-item">
                  <i class="fas fa-shield-alt"></i>

                  <div>
                    <h4>Satu Suara, Satu Pilihan</h4>

                    <p>
                      Anda hanya dapat memberikan suara satu kali dan tidak
                      dapat diubah.
                    </p>
                  </div>
                </div>

                <div class="info-item">
                  <i class="fas fa-lock"></i>

                  <div>
                    <h4>Data Aman</h4>

                    <p>
                      Suara Anda tersimpan aman dan dirahasiakan oleh sistem.
                    </p>
                  </div>
                </div>

                <div class="info-item">
                  <i class="fas fa-heart"></i>

                  <div>
                    <h4>Terima Kasih</h4>

                    <p>
                      Terima kasih telah berpartisipasi dalam Pemilihan Ketua
                      OSIS.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php else: ?>

          <div class="pending-card">
            <div class="pending-icon">
              <i class="fas fa-exclamation-circle"></i>
            </div>

            <h3>Anda Belum Memilih</h3>

            <p>
              Silakan gunakan hak suara Anda pada halaman pemilihan kandidat.
            </p>

            <a href="pilih.php" class="vote-btn"> Pilih Kandidat </a>
          </div>

          <?php endif; ?>

          <div class="bottom-card">
            <div class="bottom-text">
              <h4>Ingat!</h4>

              <p>
                Pastikan Anda logout setelah selesai untuk menjaga keamanan akun
                Anda.
              </p>
            </div>

            <a href="dashboard.php" class="dashboard-btn">
              Kembali ke Dashboard
            </a>
          </div>
        </section>
      </main>
    </div>
    <?php include '../includes/mobile-nav.php'; ?>
  </body>
</html>
