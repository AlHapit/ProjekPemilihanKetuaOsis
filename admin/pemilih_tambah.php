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

$page_title = "Tambah Pemilih";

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

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    /*
    |--------------------------------------------------------------------------
    | Cek NIS Duplikat
    |--------------------------------------------------------------------------
    */

    $cek = mysqli_query(
        $conn,
        "SELECT id
         FROM users
         WHERE nis='$nis'"
    );

    if (mysqli_num_rows($cek) > 0) {

        $error = "NIS sudah terdaftar!";

    } else {

        $insert = mysqli_query(
            $conn,
            "INSERT INTO users
            (
                nis,
                nama,
                kelas,
                jenis_kelamin,
                role,
                password,
                status,
                sudah_memilih
            )
            VALUES
            (
                '$nis',
                '$nama',
                '$kelas',
                '$jenis_kelamin',
                'siswa',
                '$password',
                '$status',
                0
            )"
        );

        if ($insert) {

            header('Location: pemilih.php');
            exit;

        } else {

            $error = "Gagal menambahkan pemilih.";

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

    <title>Tambah Pemilih</title>

    <link rel="stylesheet" href="../assets/css/variables.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/pages/pemilih-tambah.css">
    <link rel="stylesheet" href="../assets/css/mobile.css">
    <link rel="stylesheet" href="../assets/css/pemilih-tambah-mobile.css">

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

                <h2>Tambah Pemilih</h2>

                <p>
                    Tambahkan data siswa sebagai pemilih baru.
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
                        required>

                </div>

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        name="nama"
                        required>

                </div>

                <div class="form-group">

                    <label>Kelas</label>

                    <input
                        type="text"
                        name="kelas"
                        placeholder="Contoh: XI PPLG 3"
                        required>

                </div>

                <div class="form-group">

                    <label>Jenis Kelamin</label>

                    <select
                        name="jenis_kelamin"
                        required>

                        <option value="">
                            Pilih Jenis Kelamin
                        </option>

                        <option value="L">
                            Laki-Laki
                        </option>

                        <option value="P">
                            Perempuan
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        required>

                </div>

                <div class="form-group">

                    <label>Status Akun</label>

                    <select
                        name="status"
                        required>

                        <option value="aktif">
                            Aktif
                        </option>

                        <option value="nonaktif">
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
                        Simpan Pemilih

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>
<?php include '../includes/admin-mobile-nav.php'; ?>
</body>
</html>