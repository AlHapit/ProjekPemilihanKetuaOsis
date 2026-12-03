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
    "SELECT foto
     FROM candidates
     WHERE id = '$id'
     LIMIT 1"
);

if (mysqli_num_rows($query) === 0) {
    header('Location: kandidat.php');
    exit;
}

$kandidat = mysqli_fetch_assoc($query);

/*
|--------------------------------------------------------------------------
| Hapus Foto
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Hapus Data Kandidat
|--------------------------------------------------------------------------
*/

mysqli_query(
    $conn,
    "DELETE FROM candidates
     WHERE id = '$id'"
);

header('Location: kandidat.php');
exit;