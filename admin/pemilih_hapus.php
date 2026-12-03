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

if (!isset($_GET['id'])) {
    header('Location: pemilih.php');
    exit;
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Cek Data
|--------------------------------------------------------------------------
*/

$cek = mysqli_query(
    $conn,
    "SELECT id
     FROM users
     WHERE id='$id'
     AND role='siswa'
     LIMIT 1"
);

if (mysqli_num_rows($cek) === 0) {
    header('Location: pemilih.php');
    exit;
}


mysqli_query(
    $conn,
    "DELETE FROM votes
     WHERE user_id='$id'"
);

mysqli_query(
    $conn,
    "DELETE FROM users
     WHERE id='$id'
     AND role='siswa'"
);

header('Location: pemilih.php');
exit;