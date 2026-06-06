<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peserta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-secondary text-white">
            <h4>Tambah Peserta Kafe Koding</h4>
        </div>

        <div class="card-body">

            <form action="simpan.php" method="POST">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="nohp" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Universitas</label>
                    <input type="text" name="universitas" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <option>PHP</option>
                        <option>JavaScript</option>
                        <option>HTML</option>
                        <option>CSS</option>
                        <option>Laravel</option>
                        <option>Database</option>
                    </select>
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>