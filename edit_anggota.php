<?php
require_once 'koneksi.php';

// ambil id dari URL
$idAnggota = $_GET['id'] ?? null;

// query data anggota
$query = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$idAnggota'");
$dataAnggota = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-3">Edit Data Anggota</h4>

            <form action="update_anggota.php" method="POST">
                <input type="hidden" name="id" value="<?= $dataAnggota['id_anggota'] ?>">

                <div class="mb-3">
                    <input type="text" name="nama" class="form-control" 
                           value="<?= $dataAnggota['nama'] ?>" placeholder="Nama">
                </div>

                <div class="mb-3">
                    <input type="text" name="alamat" class="form-control" 
                           value="<?= $dataAnggota['alamat'] ?>" placeholder="Alamat">
                </div>

                <div class="mb-3">
                    <input type="text" name="no_hp" class="form-control" 
                           value="<?= $dataAnggota['no_hp'] ?>" placeholder="No HP">
                </div>

                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="anggota.php" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>