<?php
session_start();
require_once 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$pesan = null;

if (isset($_POST['register'])) {

    // biar aman dari spasi
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $level    = $_POST['level'];

    // cek username
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Username sudah digunakan!";
    } else {

        mysqli_query($conn, "INSERT INTO user (username, password, level) 
        VALUES ('$username', '$password', '$level')");

        // redirect ke login biar clean
        header("Location: login.php?status=register_sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.register-card {
    border-radius: 15px;
    padding: 30px;
    background: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.title-icon {
    font-size: 40px;
}
</style>

</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="register-card" style="width:350px;">

    <div class="text-center mb-3">
        <div class="title-icon">📝</div>
        <h4>Registrasi Akun</h4>
        <small class="text-muted">Buat akun baru</small>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

        <!-- LEVEL -->
        <select name="level" class="form-select mb-3" required>
            <option value="">-- Pilih Level --</option>
            <option value="user">User</option>
        </select>

        <button type="submit" name="register" class="btn btn-primary w-100 mb-2">
            Daftar
        </button>

    </form>

    <div class="text-center mt-2">
        <small>Sudah punya akun?</small><br>
        <a href="login.php" class="text-decoration-none">Login di sini</a>
    </div>

</div>

</body>
</html>