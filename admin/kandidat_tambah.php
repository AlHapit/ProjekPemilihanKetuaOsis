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

$page_title = "Tambah Kandidat";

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

    $foto = '';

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

            $foto = time() . '_' . uniqid() . '.' . $ext;

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                '../assets/images/' . $foto
            );
        }
    }

    mysqli_query(
        $conn,
        "INSERT INTO candidates
        (
            nomor_urut,
            nama,
            kelas,
            foto,
            visi,
            misi,
            status
        )
        VALUES
        (
            '$nomor_urut',
            '$nama',
            '$kelas',
            '$foto',
            '$visi',
            '$misi',
            '$status'
        )"
    );

    header('Location: kandidat.php');
    exit;
}

?>

<!doctype html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Tambah Kandidat</title>

<link rel="stylesheet" href="../assets/css/variables.css">
<link rel="stylesheet" href="../assets/css/layout.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<link rel="stylesheet" href="../assets/css/navbar.css">
<link rel="stylesheet" href="../assets/css/mobile.css">
<link rel="stylesheet" href="../assets/css/kandidat_tambah_mobile.css">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>

<style>

.form-card{
    background:#fff;
    padding:30px;
    border-radius:20px;
    border:1px solid #e5e7eb;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.form-control{
    width:100%;
    padding:12px 15px;
    border:1px solid #d1d5db;
    border-radius:10px;
    font-size:14px;
}

textarea.form-control{
    resize:vertical;
    min-height:120px;
}

.btn-submit{
    background:#ff6b00;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.btn-submit:hover{
    background:#ea580c;
}

.btn-back{
    display:inline-block;
    margin-right:10px;
    text-decoration:none;
    background:#e5e7eb;
    color:#111827;
    padding:12px 20px;
    border-radius:10px;
}

.page-header{
    margin-bottom:25px;
}

.page-header h2{
    font-size:30px;
    color:#111827;
}

.page-header p{
    color:#6b7280;
}

</style>

</head>

<body>

<div class="container">

<?php include '../includes/admind-sidebar.php'; ?>

<main class="content">

<?php include '../includes/admind-navbar.php'; ?>

<div class="page-header">
    <h2>Tambah Kandidat</h2>
    <p>Tambahkan kandidat Ketua OSIS baru.</p>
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
required
>
</div>

<div class="form-group">
<label>Nama Kandidat</label>
<input
type="text"
name="nama"
class="form-control"
required
>
</div>

<div class="form-group">
<label>Kelas</label>
<input
type="text"
name="kelas"
class="form-control"
required
>
</div>

<div class="form-group">
<label>Foto Kandidat</label>
<input
type="file"
name="foto"
class="form-control"
accept=".jpg,.jpeg,.png,.webp"
required
>
</div>

<div class="form-group">
<label>Visi</label>
<textarea
name="visi"
class="form-control"
required
></textarea>
</div>

<div class="form-group">
<label>Misi</label>
<textarea
name="misi"
class="form-control"
required
></textarea>
</div>

<div class="form-group">
<label>Status</label>

<select
name="status"
class="form-control"
required
>
<option value="aktif">
Aktif
</option>

<option value="nonaktif">
Nonaktif
</option>
</select>

</div>

<a
href="kandidat.php"
class="btn-back"
>
Kembali
</a>

<button
type="submit"
class="btn-submit"
>
Simpan Kandidat
</button>

</form>

</div>

</main>

</div>
<?php include '../includes/admin-mobile-nav.php'; ?>
</body>
</html>