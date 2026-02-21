<?php
$host = "localhost";
$user = "root";
$pass = "";
$nama_db = "db_ujianlab_hesti_0114";

$koneksi = new mysqli($host, $user, $pass, $nama_db);

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>