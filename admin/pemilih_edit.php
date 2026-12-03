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

$page_title = "Edit Pemilih";

if (!isset($_GET['id'])) {
    header('Location: pemilih.php');
    exit;
}

$id = (int) $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT *
         FROM users
         WHERE id='$id'
         AND role='siswa'
         LIMIT 1"
    )
);

if (!$data) {
    header('Location: pemilih.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nis = mysqli_real_escape_string(
        $conn,
        trim($_POST['nis'])
    );

    $nama = mysqli_real_escape_string(
        $conn,
        trim($_POST['nama'])
    );

    $kelas = mysqli_real_escape_string(
        $conn,
        trim($_POST['kelas'])
    );

    $jenis_kelamin = mysqli_real_escape_string(
        $conn,
        trim($_POST['jenis_kelamin'])
    );

    $status = mysqli_real_escape_string(
        $conn,
        trim($_POST['status'])
    );

    /*
    |--------------------------------------------------------------------------
    | Cek NIS Duplikat
    |--------------------------------------------------------------------------
    */

    $cek_nis = mysqli_query(
        $conn,
        "SELECT id
         FROM users
         WHERE nis='$nis'
         AND id != '$id'"
    );

    if (mysqli_num_rows($cek_nis) > 0) {

        $error = "NIS sudah digunakan oleh siswa lain.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | Update Dengan Password Baru
        |--------------------------------------------------------------------------
        */

        if (!empty($_POST['password'])) {

            $password = password_hash(
                $_POST['password'],
                PASSWORD_DEFAULT
            );

            $update = mysqli_query(
                $conn,
                "UPDATE users SET
                nis='$nis',
                nama='$nama',
                kelas='$kelas',
                jenis_kelamin='$jenis_kelamin',
                status='$status',
                password='$password'
                WHERE id='$id'"
            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | Update Tanpa Password Baru
            |--------------------------------------------------------------------------
            */

            $update = mysqli_query(
                $conn,
                "UPDATE users SET
                nis='$nis',
                nama='$nama',
                kelas='$kelas',
                jenis_kelamin='$jenis_kelamin',
                status='$status'
                WHERE id='$id'"
            );
        }

        if ($update) {

            header('Location: pemilih.php');
            exit;

        } else {

            $error = "Gagal memperbarui data pemilih.";

        }
    }
}

?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Edit Pemilih</title>

    <link rel="stylesheet" href="../assets/css/variables.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/mobile.css">
    <link rel="stylesheet" href="../assets/css/pemilih-tambah-mobile.css">

    <!-- pakai css tambah -->

    <link rel="stylesheet" href="../assets/css/pages/pemilih-tambah.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="container">

    <?php include '../includes/admind-sidebar.php'; ?>

    <main class="content">

        <?php include '../includes/admind-navbar.php'; ?>

        <div class="page-header">

            <div>

                <h2>Edit Pemilih</h2>

                <p>
                    Perbarui informasi data pemilih.
                </p>

            </div>

        </div>

        <div class="form-card">

            <?php if (!empty($error)) : ?>

                <div class="alert-error">

                    <?= $error; ?>

                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="form-group">

                    <label>NIS</label>

                    <input
                        type="text"
                        name="nis"
                        value="<?= htmlspecialchars($data['nis']); ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        name="nama"
                        value="<?= htmlspecialchars($data['nama']); ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Kelas</label>

                    <input
                        type="text"
                        name="kelas"
                        value="<?= htmlspecialchars($data['kelas']); ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Jenis Kelamin</label>

                    <select
                        name="jenis_kelamin"
                        required>

                        <option
                            value="L"
                            <?= $data['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>

                            Laki-Laki

                        </option>

                        <option
                            value="P"
                            <?= $data['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>

                            Perempuan

                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Password Baru</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengganti password">

                </div>

                <div class="form-group">

                    <label>Status Akun</label>

                    <select
                        name="status"
                        required>

                        <option
                            value="aktif"
                            <?= $data['status'] == 'aktif' ? 'selected' : ''; ?>>

                            Aktif

                        </option>

                        <option
                            value="nonaktif"
                            <?= $data['status'] == 'nonaktif' ? 'selected' : ''; ?>>

                            Nonaktif

                        </option>

                    </select>

                </div>

                <div class="form-actions">

                    <a
                        href="pemilih.php"
                        class="btn-back">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn-save">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Pemilih

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>
<?php include '../includes/admin-mobile-nav.php'; ?>
</body>
</html>