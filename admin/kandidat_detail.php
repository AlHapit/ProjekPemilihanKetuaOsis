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
     WHERE id = '$id'
     LIMIT 1"
);

if (mysqli_num_rows($query) === 0) {
    header('Location: kandidat.php');
    exit;
}

$kandidat = mysqli_fetch_assoc($query);

$page_title = "Detail Kandidat";

?>

<!doctype html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Detail Kandidat</title>

<link rel="stylesheet" href="../assets/css/variables.css">
<link rel="stylesheet" href="../assets/css/layout.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<link rel="stylesheet" href="../assets/css/navbar.css">
<link rel="stylesheet" href="../assets/css/mobile.css">
<link rel="stylesheet" href="../assets/css/kandidat-detail-mobile.css">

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

.detail-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:24px;
    padding:30px;
}

.profile-section{
    display:flex;
    gap:40px;
    align-items:flex-start;
    margin-bottom:30px;
}

.profile-image{
    width:260px;
    flex-shrink:0;
}

.profile-image img{
    width:100%;
    border-radius:20px;
    object-fit:cover;
}

.profile-info{
    flex:1;
}

.nomor-urut{
    display:inline-flex;
    align-items:center;
    justify-content:center;

    width:60px;
    height:60px;

    background:#ff6b00;
    color:#fff;

    border-radius:16px;

    font-size:24px;
    font-weight:700;

    margin-bottom:20px;
}

.profile-info h3{
    font-size:34px;
    color:#111827;
    margin-bottom:10px;
}

.profile-info p{
    color:#6b7280;
    font-size:16px;
    margin-bottom:10px;
}

.badge-status{
    display:inline-block;

    background:#dcfce7;
    color:#15803d;

    padding:10px 16px;

    border-radius:999px;

    font-size:14px;
    font-weight:600;

    margin-top:10px;
}

.content-box{
    background:#f8fafc;

    border-left:5px solid #ff6b00;

    border-radius:12px;

    padding:20px;

    margin-bottom:20px;
}

.content-box h4{
    color:#ea580c;
    margin-bottom:12px;
    font-size:20px;
}

.content-box p{
    color:#374151;
    line-height:1.8;
}

.action-buttons{
    margin-top:30px;

    display:flex;
    gap:12px;
}

.btn-back,
.btn-edit{
    text-decoration:none;

    padding:12px 22px;

    border-radius:12px;

    font-weight:600;
}

.btn-back{
    background:#e5e7eb;
    color:#111827;
}

.btn-edit{
    background:#ff6b00;
    color:#fff;
}

.btn-edit:hover{
    background:#ea580c;
}

@media (max-width: 768px){

    .profile-section{
        flex-direction:column;
    }

    .profile-image{
        width:100%;
    }

    .profile-info h3{
        font-size:28px;
    }

}

</style>

</head>

<body>

<div class="container">

<?php include '../includes/admind-sidebar.php'; ?>

<main class="content">

<?php include '../includes/admind-navbar.php'; ?>

<div class="page-header">
    <h2>Detail Kandidat</h2>
    <p>Informasi lengkap kandidat Ketua OSIS.</p>
</div>

<div class="detail-card">

<div class="profile-section">

<div class="profile-image">

<img
    src="../assets/images/<?= htmlspecialchars($kandidat['foto']); ?>"
    alt="<?= htmlspecialchars($kandidat['nama']); ?>"
>

</div>

<div class="profile-info">

<div class="nomor-urut">
    <?= $kandidat['nomor_urut']; ?>
</div>

<h3>
    <?= htmlspecialchars($kandidat['nama']); ?>
</h3>

<p>
    <strong>Kelas :</strong>
    <?= htmlspecialchars($kandidat['kelas']); ?>
</p>

<span class="badge-status">
    <?= ucfirst($kandidat['status']); ?>
</span>

</div>

</div>

<div class="content-box">

<h4>Visi</h4>

<p>
    <?= nl2br(htmlspecialchars($kandidat['visi'])); ?>
</p>

</div>

<div class="content-box">

<h4>Misi</h4>

<p>
    <?= nl2br(htmlspecialchars($kandidat['misi'])); ?>
</p>

</div>

<div class="action-buttons">

<a
    href="kandidat.php"
    class="btn-back"
>
    Kembali
</a>

<a
    href="kandidat_edit.php?id=<?= $kandidat['id']; ?>"
    class="btn-edit"
>
    Edit Kandidat
</a>

</div>

</div>

</main>

</div>
<?php include '../includes/admin-mobile-nav.php'; ?>
</body>
</html>