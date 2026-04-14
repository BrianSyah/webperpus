<?php
session_start();
include 'koneksi.php';

// tampilkan error biar tidak blank
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM user WHERE username='$user' AND password='$pass'");
    
    if(mysqli_num_rows($data) > 0){
        $d = mysqli_fetch_array($data);

        $_SESSION['login'] = true;
        $_SESSION['level'] = $d['level'];
        $_SESSION['username'] = $d['username'];

        header("location:index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.login-card {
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

<div class="login-card" style="width:350px;">

    <div class="text-center mb-3">
        <div class="title-icon">📚</div>
        <h4>Sistem Perpustakaan</h4>
        <small class="text-muted">Silakan login</small>
    </div>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="POST">

        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button name="login" class="btn btn-primary w-100 mb-2">
            Login
        </button>

    </form>

    <!-- 🔥 TAMBAHAN REGISTER -->
    <div class="text-center">
        <small>Belum punya akun?</small><br>
        <a href="register.php" class="text-decoration-none">
            Daftar di sini
        </a>
    </div>

</div>

</body>
</html>