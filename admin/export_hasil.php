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

/*
|--------------------------------------------------------------------------
| Data Kandidat & Suara
|--------------------------------------------------------------------------
*/

$hasil = mysqli_query(
    $conn,
    "SELECT
        c.nomor_urut,
        c.nama,
        c.kelas,
        COUNT(v.id) AS total_suara
     FROM candidates c
     LEFT JOIN votes v
     ON c.id = v.candidate_id
     GROUP BY c.id
     ORDER BY total_suara DESC"
);

/*
|--------------------------------------------------------------------------
| Statistik
|--------------------------------------------------------------------------
*/

$totalPemilih = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='siswa'"
    )
);

$totalSuara = mysqli_fetch_assoc(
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

?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Laporan Hasil Voting</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    padding:40px;
    color:#111827;
}

.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    font-size:28px;
    margin-bottom:10px;
}

.header p{
    color:#6b7280;
}

.info{
    margin-bottom:25px;
}

.info p{
    margin-bottom:6px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background:#f97316;
    color:white;
}

table th,
table td{
    border:1px solid #d1d5db;
    padding:12px;
    text-align:center;
}

.summary{
    margin-top:25px;
}

.summary p{
    margin-bottom:8px;
}

.print-btn{
    margin-top:30px;
    padding:12px 24px;
    border:none;
    border-radius:8px;
    background:#f97316;
    color:white;
    font-size:15px;
    cursor:pointer;
}

.print-btn:hover{
    background:#ea580c;
}

@media print{

    .print-btn{
        display:none;
    }

    body{
        padding:20px;
    }

}

</style>

</head>

<body>

<div class="header">

    <h1>LAPORAN HASIL PEMILIHAN KETUA OSIS</h1>

    <p>Tahun Ajaran 2025 / 2026</p>

</div>

<div class="info">

    <p>
        <strong>Status Voting :</strong>
        <?= ucfirst($setting['status'] ?? '-') ?>
    </p>

    <p>
        <strong>Tanggal Cetak :</strong>
        <?= date('d-m-Y H:i') ?>
    </p>

</div>

<table>

    <thead>

        <tr>
            <th>Ranking</th>
            <th>No Urut</th>
            <th>Nama Kandidat</th>
            <th>Kelas</th>
            <th>Total Suara</th>
        </tr>

    </thead>

    <tbody>

    <?php

    $ranking = 1;

    while ($row = mysqli_fetch_assoc($hasil)) :

    ?>

        <tr>

            <td><?= $ranking++ ?></td>

            <td>
                <?= $row['nomor_urut'] ?>
            </td>

            <td>
                <?= htmlspecialchars($row['nama']) ?>
            </td>

            <td>
                <?= htmlspecialchars($row['kelas']) ?>
            </td>

            <td>
                <?= $row['total_suara'] ?>
            </td>

        </tr>

    <?php endwhile; ?>

    </tbody>

</table>

<div class="summary">

    <p>
        <strong>Total Pemilih Terdaftar :</strong>
        <?= $totalPemilih['total'] ?>
    </p>

    <p>
        <strong>Total Suara Masuk :</strong>
        <?= $totalSuara['total'] ?>
    </p>

</div>

<button
    class="print-btn"
    onclick="window.print()"
>
    Cetak / Simpan PDF
</button>

</body>
</html>