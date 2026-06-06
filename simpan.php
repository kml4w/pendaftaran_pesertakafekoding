<?php
include "koneksi.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$nohp = $_POST['nohp'];
$universitas = $_POST['universitas'];
$kelas = $_POST['kelas'];

mysqli_query($conn, "INSERT INTO peserta (nama, email, nohp, universitas, kelas)
VALUES ('$nama', '$email', '$nohp', '$universitas', '$kelas')");

header("Location: index.php");
exit;
?>