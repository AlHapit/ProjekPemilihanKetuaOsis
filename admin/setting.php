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

$page_title = "Pengaturan Voting";

/*
|--------------------------------------------------------------------------
| Ambil Data Setting
|--------------------------------------------------------------------------
*/

$setting = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM voting_settings LIMIT 1"
    )
);

/*
|--------------------------------------------------------------------------
| Simpan
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tanggal_mulai   = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $status          = $_POST['status'];

    if ($setting) {

        mysqli_query(
            $conn,
            "UPDATE voting_settings
             SET
             tanggal_mulai='$tanggal_mulai',
             tanggal_selesai='$tanggal_selesai',
             status='$status'
             WHERE id='{$setting['id']}'"
        );

    } else {

        mysqli_query(
            $conn,
            "INSERT INTO voting_settings
            (
                tanggal_mulai,
                tanggal_selesai,
                status
            )
            VALUES
            (
                '$tanggal_mulai',
                '$tanggal_selesai',
                '$status'
            )"
        );

    }

    header('Location: setting.php?success=1');
    exit;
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

<title>Pengaturan Voting</title>

<link rel="stylesheet" href="../assets/css/variables.css">
<link rel="stylesheet" href="../assets/css/layout.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<link rel="stylesheet" href="../assets/css/navbar.css">
<link rel="stylesheet" href="../assets/css/pages/setting.css">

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

<div class="setting-grid">

<div class="setting-card">

    <div class="setting-header">

        <h2>Pengaturan Voting</h2>

        <p>
            Atur periode dan status voting Ketua OSIS.
        </p>

    </div>

    <?php if (isset($_GET['success'])) : ?>

    <div class="alert-success">
        Pengaturan berhasil disimpan.
    </div>

    <?php endif; ?>

    <form method="POST">

        <div class="form-group">

            <label>Tanggal Mulai</label>

            <input
                type="datetime-local"
                name="tanggal_mulai"
                value="<?= !empty($setting['tanggal_mulai'])
                    ? date('Y-m-d\TH:i', strtotime($setting['tanggal_mulai']))
                    : ''; ?>"
                required
            >

        </div>

        <div class="form-group">

            <label>Tanggal Selesai</label>

            <input
                type="datetime-local"
                name="tanggal_selesai"
                value="<?= !empty($setting['tanggal_selesai'])
                    ? date('Y-m-d\TH:i', strtotime($setting['tanggal_selesai']))
                    : ''; ?>"
                required
            >

        </div>

        <div class="form-group">

            <label>Status Voting</label>

            <select name="status">

                <option
                    value="aktif"
                    <?= ($setting['status'] ?? '') == 'aktif'
                    ? 'selected'
                    : ''; ?>
                >
                    Aktif
                </option>

                <option
                    value="tutup"
                    <?= ($setting['status'] ?? '') == 'tutup'
                    ? 'selected'
                    : ''; ?>
                >
                    Tutup
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="save-btn"
        >
            Simpan Pengaturan
        </button>

    </form>

</div>

<div class="setting-info-card">

        <h3>Status Saat Ini</h3>

        <div class="info-item">
            <span>Status Voting</span>
            <strong>
                <?= ucfirst($setting['status'] ?? 'Belum Diatur'); ?>
            </strong>
        </div>

        <div class="info-item">
            <span>Tanggal Mulai</span>
            <strong>
                <?= !empty($setting['tanggal_mulai'])
                    ? date('d M Y H:i', strtotime($setting['tanggal_mulai']))
                    : '-'; ?>
            </strong>
        </div>

        <div class="info-item">
            <span>Tanggal Selesai</span>
            <strong>
                <?= !empty($setting['tanggal_selesai'])
                    ? date('d M Y H:i', strtotime($setting['tanggal_selesai']))
                    : '-'; ?>
            </strong>
        </div>

    </div>

</div>

</main>

</div>

</body>
</html>