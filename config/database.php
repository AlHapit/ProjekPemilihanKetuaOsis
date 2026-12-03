<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "projek_voting_pemilihan_ketua_osis";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}