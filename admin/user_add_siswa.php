<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $nama         = $_POST['nama'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $kelas        = $_POST['kelas'];
    $nis          = $_POST['nis'];
    $tempat_pkl   = $_POST['tempat_pkl'];

    if(tambah_user($username, $password, $nama, $asal_sekolah, $kelas, $nis, $tempat_pkl, 'siswa')) {
        header("Location: user_list.php");
        exit;
    } else {
        $error = "Gagal menambah user!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="../assets/css/bs.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h4>Tambah Siswa Baru</h4>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
        <input type="text" name="asal_sekolah" class="form-control mb-2" placeholder="Asal Sekolah" required>
        <input type="text" name="kelas" class="form-control mb-2" placeholder="Kelas">
        <input type="text" name="nis" class="form-control mb-2" placeholder="NIS">
        <input type="text" name="tempat_pkl" class="form-control mb-2" placeholder="Tempat PKL">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="user_list.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
