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

$page_title = "Hasil Voting";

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

$total_vote = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM votes"
    )
);

$setting = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT *
         FROM voting_settings
         LIMIT 1"
    )
);

$totalPemilih = $total_pemilih['total'];
$totalSuara   = $total_vote['total'];

$persentase = 0;

if ($totalPemilih > 0) {
    $persentase = round(
        ($totalSuara / $totalPemilih) * 100
    );
}

/*
|--------------------------------------------------------------------------
| Kandidat
|--------------------------------------------------------------------------
*/

$kandidat = mysqli_query(
    $conn,
    "SELECT
        c.*,
        COUNT(v.id) AS total_suara
     FROM candidates c
     LEFT JOIN votes v
     ON c.id = v.candidate_id
     GROUP BY c.id
     ORDER BY total_suara DESC"
);

$leader = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT
            c.nama,
            COUNT(v.id) AS total_suara
         FROM candidates c
         LEFT JOIN votes v
         ON c.id = v.candidate_id
         GROUP BY c.id
         ORDER BY total_suara DESC
         LIMIT 1"
    )
);
$chartLabels = [];
$chartVotes = [];

$chartQuery = mysqli_query(
    $conn,
    "SELECT
        c.nama,
        COUNT(v.id) AS total_suara
     FROM candidates c
     LEFT JOIN votes v
     ON c.id = v.candidate_id
     GROUP BY c.id
     ORDER BY total_suara DESC"
);

while ($chart = mysqli_fetch_assoc($chartQuery)) {

    $chartLabels[] = $chart['nama'];
    $chartVotes[] = $chart['total_suara'];

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Hasil Voting</title>

    <link rel="stylesheet" href="../assets/css/variables.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/pages/hasil.css">
    <link rel="stylesheet" href="../assets/css/mobile.css">
    <link rel="stylesheet" href="../assets/css/hasil-mobile-admin.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

</head>

<body>

<div class="container">

    <?php include '../includes/admind-sidebar.php'; ?>

    <main class="content">

        <?php include '../includes/admind-navbar.php'; ?>

        <!-- HEADER -->

        <div class="hasil-header">

            <div>

                <h2>Hasil Pemilihan Ketua OSIS</h2>

                <p>
                    Monitoring hasil voting secara realtime.
                </p>

            </div>

            <a
    href="export_hasil.php"
    class="export-btn"
    target="_blank"
>
                <i class="fa-solid fa-file-pdf"></i>

                Export Laporan
            </a>

        </div>

        <!-- STATISTIK -->

        <div class="hasil-stats">

            <div class="hasil-stat-card">

                <i class="fa-solid fa-users"></i>

                <div>

                    <h4>Total Pemilih</h4>

                    <span>
                        <?= $totalPemilih ?>
                    </span>

                </div>

            </div>

            <div class="hasil-stat-card">

                <i class="fa-solid fa-check-circle"></i>

                <div>

                    <h4>Suara Masuk</h4>

                    <span>
                        <?= $totalSuara ?>
                    </span>

                </div>

            </div>

            <div class="hasil-stat-card">

                <i class="fa-solid fa-clock"></i>

                <div>

                    <h4>Belum Memilih</h4>

                    <span>
                        <?= $belum_memilih['total'] ?>
                    </span>

                </div>

            </div>

            <div class="hasil-stat-card">

                <i class="fa-solid fa-chart-line"></i>

                <div>

                    <h4>Partisipasi</h4>

                    <span>
                        <?= $persentase ?>%
                    </span>

                </div>

            </div>

        </div>

        <!-- GRID -->

        <div class="hasil-grid">

            <!-- KIRI -->

            <div class="hasil-card">

                <div class="card-title">

                    <h3>Perolehan Suara Kandidat</h3>

                </div>
                

                <?php

                $rank = 1;

                mysqli_data_seek($kandidat, 0);

                while ($row = mysqli_fetch_assoc($kandidat)) :

                    $persenSuara = 0;

                    if ($totalSuara > 0) {

                        $persenSuara = round(
                            ($row['total_suara'] / $totalSuara) * 100
                        );

                    }

                ?>

                <div class="candidate-item">

                    <div class="candidate-rank">
                        <?= $rank++ ?>
                    </div>

                    <img
                        src="../assets/images/<?= $row['foto']; ?>"
                        class="candidate-photo"
                        alt="<?= $row['nama']; ?>"
                    >

                    <div class="candidate-info">

                        <h4>
                            <?= htmlspecialchars($row['nama']); ?>
                        </h4>

                        <p>
                            <?= htmlspecialchars($row['kelas']); ?>
                        </p>

                        <div class="progress-bar">

                            <div
                                class="progress-fill"
                                style="width: <?= $persenSuara ?>%;"
                            ></div>

                        </div>

                    </div>

                    <div class="candidate-vote">

                        <strong>
                            <?= $row['total_suara']; ?>
                        </strong>

                        <span>Suara</span>

                        <small>
                            <?= $persenSuara ?>%
                        </small>

                    </div>

                </div>

                <?php endwhile; ?>

            </div>

            <!-- KANAN -->

            <div class="right-column">

                <div class="hasil-card">

                    <div class="card-title">
                        <h3>Ringkasan Voting</h3>
                    </div>

                    <div class="summary-item">
                        <span>Total Suara Masuk</span>
                        <strong><?= $totalSuara ?></strong>
                    </div>

                    <div class="summary-item">
                        <span>Tingkat Partisipasi</span>
                        <strong><?= $persentase ?>%</strong>
                    </div>

                    <div class="summary-item">
                        <span>Kandidat Teratas</span>
                        <strong>
                            <?= $leader['nama'] ?? '-' ?>
                        </strong>
                    </div>

                </div>

                <div class="hasil-card">

                    <div class="card-title">
                        <h3>Informasi Voting</h3>
                    </div>

                    <div class="summary-item">
                        <span>Status</span>
                        <strong>
                            <?= ucfirst($setting['status'] ?? 'Tutup') ?>
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Tanggal Mulai</span>
                        <strong>
                            <?= $setting['tanggal_mulai'] ?? '-' ?>
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Tanggal Selesai</span>
                        <strong>
                            <?= $setting['tanggal_selesai'] ?? '-' ?>
                        </strong>
                    </div>

                </div>

            </div>

        </div>
<div class="chart-card">

    <div class="card-title">
        <h3>Grafik Hasil Voting</h3>
    </div>

    <div class="chart-grid">

        <div class="chart-wrapper">
            <canvas id="voteChart"></canvas>
        </div>

        <div class="chart-detail">

            <?php

            mysqli_data_seek($kandidat, 0);

            while ($row = mysqli_fetch_assoc($kandidat)) :

                $persen = 0;

                if ($totalSuara > 0) {
                    $persen = round(
                        ($row['total_suara'] / $totalSuara) * 100
                    );
                }

            ?>

            <div class="detail-item">

                <div>

                    <strong>
                        <?= htmlspecialchars($row['nama']); ?>
                    </strong>

                    <span>
                        <?= $row['total_suara']; ?> suara
                    </span>

                </div>

                <b>
                    <?= $persen; ?>%
                </b>

            </div>

            <?php endwhile; ?>

        </div>

    </div>

</div>
    </main>

</div>
<?php include '../includes/admin-mobile-nav.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

window.chartLabels = <?= json_encode($chartLabels); ?>;
window.chartVotes = <?= json_encode($chartVotes); ?>;

</script>

<script src="../assets/js/pages/hasil.js"></script>
</body>
</html>