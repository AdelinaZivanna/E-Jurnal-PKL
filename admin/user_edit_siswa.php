<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

$id = $_GET['id'];
$data = get_user_by_id($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $nama         = $_POST['nama'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $kelas        = $_POST['kelas'];
    $nis          = $_POST['nis'];
    $tempat_pkl   = $_POST['tempat_pkl'];

    update_user($id, $username, $password, $nama, $asal_sekolah, $kelas, $nis, $tempat_pkl);
    header("Location: user_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Siswa</title>
  <link rel="stylesheet" href="../assets/css/bs.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h4>Edit Siswa</h4>
  <form method="POST">
    <input type="text" name="username" class="form-control mb-2" value="<?= $data['username'] ?>" required>
    <input type="text" name="password" class="form-control mb-2" value="<?= $data['password'] ?>" required>
    <input type="text" name="nama" class="form-control mb-2" value="<?= $data['nama'] ?>" required>
    <input type="text" name="asal_sekolah" class="form-control mb-2" value="<?= $data['asal_sekolah'] ?>">
    <input type="text" name="kelas" class="form-control mb-2" value="<?= $data['kelas'] ?>">
    <input type="text" name="nis" class="form-control mb-2" value="<?= $data['nis'] ?>">
    <input type="text" name="tempat_pkl" class="form-control mb-2" value="<?= $data['tempat_pkl'] ?>">
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="user_list.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
