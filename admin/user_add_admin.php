<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama     = $_POST['nama'];

    if(tambah_user($username, $password, $nama, '-', '-', '-', '-', 'admin')) {
        header("Location: user_list.php");
        exit;
    } else {
        $error = "Gagal menambah admin!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Admin</title>
    <link rel="stylesheet" href="../assets/css/bs.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h4>Tambah Admin Baru</h4>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="user_list.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
