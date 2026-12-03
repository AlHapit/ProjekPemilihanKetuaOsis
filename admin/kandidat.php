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

$page_title = "Data Kandidat";

/*
|--------------------------------------------------------------------------
| Statistik
|--------------------------------------------------------------------------
*/

$total_kandidat = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM candidates"
    )
);

$kandidat_aktif = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM candidates
         WHERE status='aktif'"
    )
);

$total_suara = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM votes"
    )
);

$data_kandidat = mysqli_query(
    $conn,
    "SELECT *
     FROM candidates
     ORDER BY nomor_urut ASC"
);

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Data Kandidat</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/kandidat.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css" />
    <link rel="stylesheet" href="../assets/css/admin-kandidat-mobile.css" />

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

        <div class="page-header">
          <div>
            <h2>Kelola Data Kandidat</h2>

            <p>Kelola seluruh kandidat Ketua OSIS.</p>
          </div>

          <a href="kandidat_tambah.php" class="btn-add">
            <i class="fa-solid fa-plus"></i>
            Tambah Kandidat
          </a>
        </div>

        <!-- Statistik -->

        <div class="stats-grid">
          <div class="stat-card">
            <i class="fa-solid fa-users"></i>

            <div>
              <h3>Total Kandidat</h3>
              <span> <?= $total_kandidat['total']; ?> </span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-circle-check"></i>

            <div>
              <h3>Kandidat Aktif</h3>
              <span> <?= $kandidat_aktif['total']; ?> </span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-vote-yea"></i>

            <div>
              <h3>Total Suara</h3>
              <span><?= $total_suara['total']; ?></span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-list-ol"></i>

            <div>
              <h3>Nomor Urut</h3>
              <span><?= $total_kandidat['total']; ?></span>
            </div>
          </div>
        </div>

        <!-- Tabel -->

        <!-- Tabel -->

        <div class="table-card">
          <div class="table-header">
            <h3>Daftar Kandidat</h3>
          </div>

          <div class="table-wrapper">
            <table>
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th>Visi</th>
                  <th>Misi</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php $no = 1; mysqli_data_seek($data_kandidat, 0); while ($row
                = mysqli_fetch_assoc($data_kandidat)) : ?>

                <tr>
                  <td><?= $no++; ?></td>

                  <td>
                    <strong> <?= htmlspecialchars($row['nama']); ?> </strong>
                  </td>

                  <td><?= htmlspecialchars($row['kelas']); ?></td>

                  <td><?= htmlspecialchars($row['visi']); ?></td>

                  <td><?= htmlspecialchars($row['misi']); ?></td>

                  <td>
                    <span class="badge-status">
                      <?= ucfirst($row['status']); ?>
                    </span>
                  </td>

                  <td>
                    <div class="action-buttons">
                      <a
                        href="kandidat_detail.php?id=<?= $row['id']; ?>"
                        class="btn-view"
                      >
                        <i class="fa-solid fa-eye"></i>
                      </a>

                      <a
                        href="kandidat_edit.php?id=<?= $row['id']; ?>"
                        class="btn-edit"
                      >
                        <i class="fa-solid fa-pen"></i>
                      </a>

                      <a
                        href="kandidat_hapus.php?id=<?= $row['id']; ?>"
                        class="btn-delete"
                        onclick="return confirm('Hapus kandidat ini?');"
                      >
                        <i class="fa-solid fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>

                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Preview Kandidat -->

        <div class="preview-section">
          <h3>Preview Kandidat</h3>

          <div class="candidate-grid">
            <?php mysqli_data_seek($data_kandidat, 0); while ($row =
            mysqli_fetch_assoc($data_kandidat)) : ?>

            <div class="candidate-card">
              <span class="candidate-number"> <?= $row['nomor_urut']; ?> </span>

              <img
                class="candidate-image"
                src="../assets/images/<?= $row['foto']; ?>"
                alt="<?= htmlspecialchars($row['nama']); ?>"
              />

              <div class="candidate-content">
                <h3><?= htmlspecialchars($row['nama']); ?></h3>

                <span class="candidate-class">
                  <?= htmlspecialchars($row['kelas']); ?>
                </span>

                <div class="candidate-info">
                  <h4>Visi</h4>

                  <p><?= htmlspecialchars($row['visi']); ?></p>
                </div>

                <div class="candidate-info">
                  <h4>Misi</h4>

                  <p><?= htmlspecialchars($row['misi']); ?></p>
                </div>
              </div>

              <div class="card-actions">
                <a
                  href="kandidat_detail.php?id=<?= $row['id']; ?>"
                  class="detail-btn"
                >
                  Detail
                </a>

                <a
                  href="kandidat_edit.php?id=<?= $row['id']; ?>"
                  class="edit-btn"
                >
                  Edit
                </a>

                <a
                  href="kandidat_hapus.php?id=<?= $row['id']; ?>"
                  class="delete-btn"
                  onclick="return confirm('Hapus kandidat ini?');"
                >
                  Hapus
                </a>
              </div>
            </div>

            <?php endwhile; ?>
          </div>
        </div>
      </main>
    </div>
    <?php include '../includes/admin-mobile-nav.php'; ?>
  </body>
</html>
