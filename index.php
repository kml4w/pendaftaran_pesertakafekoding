<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Kafe Koding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Peserta Kafe Koding</h3>
        <a href="create.php" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-striped table-bordered">
                <tr class="table-dark">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Universitas</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM peserta");

                while ($row = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['nohp']; ?></td>
                    <td><?= $row['universitas']; ?></td>
                    <td><span class="badge bg-info"><?= $row['kelas']; ?></span></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>

            </table>

        </div>
    </div>

</div>

</body>
</html>