<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Data</h2>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $d['id'] ?>">
    nama_mahasiswa: <input type="text" name="nama_mahasiswa" value="<?= $d['nama_mahasiswa'] ?>"><br>
    prodi_mahasiswa: <input type="text" name="prodi_mahasiswa" value="<?= $d['prodi_mahasiswa'] ?>"><br>
    <button type="submit">Update</button>
</form>
