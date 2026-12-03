<?php

session_start();

require '../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: ../index.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: kandidat.php');
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM candidates
     WHERE id='$id'
     LIMIT 1"
);

if (mysqli_num_rows($query) === 0) {
    header('Location: kandidat.php');
    exit;
}

$kandidat = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nomor_urut = mysqli_real_escape_string(
        $conn,
        $_POST['nomor_urut']
    );

    $nama = mysqli_real_escape_string(
        $conn,
        $_POST['nama']
    );

    $kelas = mysqli_real_escape_string(
        $conn,
        $_POST['kelas']
    );

    $visi = mysqli_real_escape_string(
        $conn,
        $_POST['visi']
    );

    $misi = mysqli_real_escape_string(
        $conn,
        $_POST['misi']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    $foto = $kandidat['foto'];

    if (
        isset($_FILES['foto']) &&
        $_FILES['foto']['error'] === 0
    ) {

        $ext = strtolower(
            pathinfo(
                $_FILES['foto']['name'],
                PATHINFO_EXTENSION
            )
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {

            if (
                !empty($kandidat['foto']) &&
                file_exists(
                    "../assets/images/" . $kandidat['foto']
                )
            ) {
                unlink(
                    "../assets/images/" . $kandidat['foto']
                );
            }

            $foto =
                time() .
                '_' .
                uniqid() .
                '.' .
                $ext;

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                "../assets/images/" . $foto
            );
        }
    }

    mysqli_query(
        $conn,
        "UPDATE candidates SET

        nomor_urut = '$nomor_urut',
        nama       = '$nama',
        kelas      = '$kelas',
        foto       = '$foto',
        visi       = '$visi',
        misi       = '$misi',
        status     = '$status'

        WHERE id = '$id'"
    );

    header('Location: kandidat.php');
    exit;
}

$page_title = "Edit Kandidat";

?>

<!doctype html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Edit Kandidat</title>

<link rel="stylesheet" href="../assets/css/variables.css">
<link rel="stylesheet" href="../assets/css/layout.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<link rel="stylesheet" href="../assets/css/navbar.css">
<link rel="stylesheet" href="../assets/css/mobile.css">
<link rel="stylesheet" href="../assets/css/kandidat-edit-mobile.css">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>

<style>

.page-header{
    margin-bottom:25px;
}

.page-header h2{
    font-size:32px;
    color:#111827;
    margin-bottom:8px;
}

.page-header p{
    color:#6b7280;
}

.form-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:24px;
    padding:30px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#111827;
}

.form-control{
    width:100%;
    padding:14px;
    border:1px solid #d1d5db;
    border-radius:12px;
    font-size:14px;
}

textarea.form-control{
    min-height:120px;
    resize:vertical;
}

.current-photo{
    width:180px;
    border-radius:16px;
    margin-bottom:15px;
    display:block;
}

.button-group{
    display:flex;
    gap:12px;
    margin-top:25px;
}

.btn-back,
.btn-save{
    padding:12px 20px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
}

.btn-back{
    background:#e5e7eb;
    color:#111827;
}

.btn-save{
    border:none;
    cursor:pointer;
    background:#ff6b00;
    color:#fff;
}

.btn-save:hover{
    background:#ea580c;
}

</style>

</head>

<body>

<div class="container">

<?php include '../includes/admind-sidebar.php'; ?>

<main class="content">

<?php include '../includes/admind-navbar.php'; ?>

<div class="page-header">
    <h2>Edit Kandidat</h2>
    <p>Perbarui data kandidat Ketua OSIS.</p>
</div>

<div class="form-card">

<form
    method="POST"
    enctype="multipart/form-data"
>

<div class="form-group">

<label>Nomor Urut</label>

<input
    type="number"
    name="nomor_urut"
    class="form-control"
    value="<?= $kandidat['nomor_urut']; ?>"
    required
>

</div>

<div class="form-group">

<label>Nama Kandidat</label>

<input
    type="text"
    name="nama"
    class="form-control"
    value="<?= htmlspecialchars($kandidat['nama']); ?>"
    required
>

</div>

<div class="form-group">

<label>Kelas</label>

<input
    type="text"
    name="kelas"
    class="form-control"
    value="<?= htmlspecialchars($kandidat['kelas']); ?>"
    required
>

</div>

<div class="form-group">

<label>Foto Saat Ini</label>

<img
    src="../assets/images/<?= htmlspecialchars($kandidat['foto']); ?>"
    class="current-photo"
>

<input
    type="file"
    name="foto"
    class="form-control"
>

</div>

<div class="form-group">

<label>Visi</label>

<textarea
    name="visi"
    class="form-control"
    required
><?= htmlspecialchars($kandidat['visi']); ?></textarea>

</div>

<div class="form-group">

<label>Misi</label>

<textarea
    name="misi"
    class="form-control"
    required
><?= htmlspecialchars($kandidat['misi']); ?></textarea>

</div>

<div class="form-group">

<label>Status</label>

<select
    name="status"
    class="form-control"
>

<option
value="aktif"
<?= $kandidat['status'] == 'aktif' ? 'selected' : ''; ?>
>
Aktif
</option>

<option
value="nonaktif"
<?= $kandidat['status'] == 'nonaktif' ? 'selected' : ''; ?>
>
Nonaktif
</option>

</select>

</div>

<div class="button-group">

<a
    href="kandidat.php"
    class="btn-back"
>
    Kembali
</a>

<button
    type="submit"
    class="btn-save"
>
    Simpan Perubahan
</button>

</div>

</form>

</div>

</main>

</div>
<?php include '../includes/admin-mobile-nav.php'; ?>
</body>
</html>