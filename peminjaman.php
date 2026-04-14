<?php
session_start();
require_once 'koneksi.php';

// validasi login
if (empty($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

// ambil data dropdown
$listBuku    = mysqli_query($conn, "SELECT * FROM buku");
$listAnggota = mysqli_query($conn, "SELECT * FROM anggota");

// ambil data peminjaman (join)
$queryPinjam = mysqli_query($conn, "
    SELECT pj.*, bk.judul, ag.nama 
    FROM peminjaman pj
    INNER JOIN buku bk ON pj.id_buku = bk.id_buku
    INNER JOIN anggota ag ON pj.id_anggota = ag.id_anggota
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f1f5f9; }
        .card { border-radius: 12px; }
        .btn { border-radius: 6px; }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container">
        <span class="navbar-brand">📚 Sistem Perpustakaan</span>

        <div>
            <span class="text-white me-3">
                👤 <?= $_SESSION['username'] ?>
            </span>
            <a href="index.php" class="btn btn-light btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

<div class="card p-4 shadow-sm">

<div class="d-flex justify-content-between mb-3">
    <h4>📥 Data Transaksi Peminjaman</h4>
</div>

<!-- FORM -->
<form action="simpan_peminjaman.php" method="POST" class="row g-3 mb-4">

    <div class="col-md-3">
        <select name="id_buku" class="form-select" required>
            <option value="">Pilih Buku</option>
            <?php while ($bk = mysqli_fetch_assoc($listBuku)) : ?>
                <option value="<?= $bk['id_buku'] ?>">
                    <?= $bk['judul'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <select name="id_anggota" class="form-select" required>
            <option value="">Pilih Anggota</option>
            <?php while ($ag = mysqli_fetch_assoc($listAnggota)) : ?>
                <option value="<?= $ag['id_anggota'] ?>">
                    <?= $ag['nama'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <input type="date" name="tanggal_pinjam" class="form-control" required>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-success w-100">
            Tambah Peminjaman
        </button>
    </div>

</form>

<!-- TABEL -->
<div class="table-responsive">
<table class="table table-bordered table-hover text-center align-middle">

<thead class="table-primary">
<tr>
    <th>No</th>
    <th>Judul Buku</th>
    <th>Nama Anggota</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$noUrut = 1;
while ($row = mysqli_fetch_assoc($queryPinjam)) :
?>
<tr>
    <td><?= $noUrut++ ?></td>
    <td><?= $row['judul'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['tanggal_pinjam'] ?></td>

    <!-- STATUS -->
    <td>
        <?php if ($row['status'] === 'dipinjam'): ?>
            <span class="badge bg-warning text-dark">Dipinjam</span>
        <?php else: ?>
            <span class="badge bg-success">Selesai</span>
        <?php endif; ?>
    </td>

    <!-- AKSI -->
    <td>
        <?php if ($row['status'] === 'dipinjam'): ?>
            <a href="kembalikan.php?id=<?= $row['id_pinjam'] ?>" 
               class="btn btn-success btn-sm">
               ✔
            </a>
        <?php endif; ?>

        <a href="hapus_peminjaman.php?id=<?= $row['id_pinjam'] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus data ini?')">
           🗑
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>

</table>
</div>

</div>
</div>

</body>
</html>