<?php
$koneksi = mysqli_connect("localhost", "root", "", "univ");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
