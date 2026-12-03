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

$page_title = "Data Pemilih";

/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/

$keyword = '';

if (isset($_GET['search'])) {
    $keyword = trim($_GET['search']);
}

/*
|--------------------------------------------------------------------------
| Statistik
|--------------------------------------------------------------------------
*/

$total_pemilih = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'"
    )
);

$sudah_vote = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'
         AND sudah_memilih = 1"
    )
);

$belum_vote = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'
         AND sudah_memilih = 0"
    )
);

$akun_aktif = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'
         AND status='aktif'"
    )
);

/*
|--------------------------------------------------------------------------
| Data Pemilih
|--------------------------------------------------------------------------
*/

$query = "
SELECT *
FROM users
WHERE role='siswa'
";

if (!empty($keyword)) {

    $keyword = mysqli_real_escape_string(
        $conn,
        $keyword
    );

    $query .= "
    AND (
        nama LIKE '%$keyword%'
        OR nis LIKE '%$keyword%'
        OR kelas LIKE '%$keyword%'
    )
    ";
}

$query .= " ORDER BY nama ASC";

$data_pemilih = mysqli_query(
    $conn,
    $query
);

$data_pemilih_mobile = mysqli_query($conn, $query);

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Data Pemilih</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/pemilih.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css" />
    <link rel="stylesheet" href="../assets/css/pemilih-mobile.css" />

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

        <!-- HEADER -->

        <div class="page-header">
          <div>
            <h2>Kelola Data Pemilih</h2>

            <p>
              Kelola seluruh siswa yang terdaftar sebagai pemilih dalam sistem
              voting.
            </p>
          </div>

          <a href="pemilih_tambah.php" class="btn-add">
            <i class="fa-solid fa-plus"></i>
            Tambah Pemilih
          </a>
        </div>

        <!-- STATISTIK -->

        <div class="stats-grid">
          <div class="stat-card">
            <i class="fa-solid fa-users"></i>

            <div>
              <h3>Total Pemilih</h3>

              <span> <?= $total_pemilih['total']; ?> </span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-circle-check"></i>

            <div>
              <h3>Sudah Vote</h3>

              <span> <?= $sudah_vote['total']; ?> </span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-clock"></i>

            <div>
              <h3>Belum Vote</h3>

              <span> <?= $belum_vote['total']; ?> </span>
            </div>
          </div>

          <div class="stat-card">
            <i class="fa-solid fa-user-check"></i>

            <div>
              <h3>Pemilih Aktif</h3>

              <span> <?= $akun_aktif['total']; ?> </span>
            </div>
          </div>
        </div>

        <!-- TABLE -->

        <div class="table-card">
          <div class="table-header">
            <h3>Daftar Pemilih</h3>

            <form method="GET" class="search-form">
              <input
                type="text"
                name="search"
                placeholder="Cari pemilih..."
                value="<?= htmlspecialchars($keyword); ?>"
              />

              <button type="submit">
                <i class="fa-solid fa-search"></i>
              </button>
            </form>
          </div>

          <div class="table-wrapper">
            <table>
              <thead>
                <tr>
                  <th>No</th>
                  <th>NIS</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th>Jenis Kelamin</th>
                  <th>Status Vote</th>
                  <th>Status Akun</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php if(mysqli_num_rows($data_pemilih) > 0): ?> <?php $no = 1;
                while($row = mysqli_fetch_assoc($data_pemilih)): ?>

                <tr>
                  <td><?= $no++; ?></td>

                  <td><?= htmlspecialchars($row['nis']); ?></td>

                  <td>
                    <strong> <?= htmlspecialchars($row['nama']); ?> </strong>
                  </td>

                  <td><?= htmlspecialchars($row['kelas']); ?></td>

                  <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>

                  <td>
                    <?php if($row['sudah_memilih'] == 1): ?>

                    <span class="badge success"> Sudah Vote </span>

                    <?php else: ?>

                    <span class="badge danger"> Belum Vote </span>

                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($row['status'] == 'aktif'): ?>

                    <span class="badge active"> Aktif </span>

                    <?php else: ?>

                    <span class="badge inactive"> Nonaktif </span>

                    <?php endif; ?>
                  </td>

                  <td>
                    <div class="action-buttons">
                      <a
                        href="pemilih_edit.php?id=<?= $row['id']; ?>"
                        class="btn-edit"
                      >
                        <i class="fa-solid fa-pen"></i>
                      </a>

                      <a
                        href="pemilih_hapus.php?id=<?= $row['id']; ?>"
                        class="btn-delete"
                        onclick="return confirm('Hapus pemilih ini?');"
                      >
                        <i class="fa-solid fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>

                <?php endwhile; ?> <?php else: ?>

                <tr>
                  <td colspan="8" class="empty-data">
                    Data pemilih tidak ditemukan.
                  </td>
                </tr>

                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <div class="mobile-voters">
            <?php while($row = mysqli_fetch_assoc($data_pemilih_mobile)): ?>

            <div class="voter-card">
              <div class="voter-info">
                <h4><?= htmlspecialchars($row['nama']); ?></h4>

                <span class="nis">
                  NIS : <?= htmlspecialchars($row['nis']); ?>
                </span>

                <span class="kelas">
                  <?= htmlspecialchars($row['kelas']); ?>
                </span>

                <div class="voter-badges">
                  <?php if($row['sudah_memilih'] == 1): ?>

                  <span class="badge success"> Sudah Vote </span>

                  <?php else: ?>

                  <span class="badge danger"> Belum Vote </span>

                  <?php endif; ?> <?php if($row['status'] == 'aktif'): ?>

                  <span class="badge active"> Aktif </span>

                  <?php else: ?>

                  <span class="badge inactive"> Nonaktif </span>

                  <?php endif; ?>
                </div>
              </div>

              <div class="mobile-actions">
                <a
                  href="pemilih_edit.php?id=<?= $row['id']; ?>"
                  class="btn-edit"
                >
                  <i class="fa-solid fa-pen"></i>
                </a>

                <a
                  href="pemilih_hapus.php?id=<?= $row['id']; ?>"
                  class="btn-delete"
                  onclick="return confirm('Hapus pemilih ini?');"
                >
                  <i class="fa-solid fa-trash"></i>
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
