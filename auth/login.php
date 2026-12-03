<?php

session_start();

require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$nis = mysqli_real_escape_string(
    $conn,
    trim($_POST['nis'])
);

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE nis = '$nis'
     AND status = 'aktif'
     LIMIT 1"
);

if (mysqli_num_rows($query) === 1) {

    $user = mysqli_fetch_assoc($query);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['kelas'] = $user['kelas'];
    $_SESSION['role'] = $user['role'];

if ($user['role'] === 'admin') {

    header('Location: ../admin/index.php');

} else {

    header('Location: ../siswa/dashboard.php');

}

exit;
}

echo "
<script>
alert('NIS tidak ditemukan!');
window.location.href='../index.php';
</script>
";