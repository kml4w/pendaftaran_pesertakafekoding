<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$nohp = $_POST['nohp'];
$universitas = $_POST['universitas'];
$kelas = $_POST['kelas'];

mysqli_query($conn, "UPDATE peserta SET 
nama='$nama',
email='$email',
nohp='$nohp',
universitas='$universitas',
kelas='$kelas'
WHERE id='$id'");

header("Location: index.php");
exit;
?>