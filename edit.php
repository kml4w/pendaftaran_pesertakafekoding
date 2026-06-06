<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM peserta WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-secondary text-white">
            <h4>Edit Peserta</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $row['email']; ?>">
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="nohp" class="form-control" value="<?= $row['nohp']; ?>">
                </div>

                <div class="mb-3">
                    <label>Universitas</label>
                    <input type="text" name="universitas" class="form-control" value="<?= $row['universitas']; ?>">
                </div>

                <div class="mb-3">
                    <label>Kelas</label>
                    <select name="kelas" class="form-select">
                        <?php
                        $kelas = ["PHP","JavaScript","HTML","CSS","Laravel","Database"];
                        foreach ($kelas as $k) {
                            $sel = ($row['kelas'] == $k) ? "selected" : "";
                            echo "<option $sel>$k</option>";
                        }
                        ?>
                    </select>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>