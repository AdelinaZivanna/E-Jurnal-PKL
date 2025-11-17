<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

$id = $_GET['id'];
$data = get_user_by_id($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama     = $_POST['nama'];

    update_user_admin($id, $username, $password, $nama);
    header("Location: user_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Admin</title>
  <link rel="stylesheet" href="../assets/css/bs.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h4>Edit Admin</h4>
  <form method="POST">
    <input type="text" name="username" class="form-control mb-2" value="<?= $data['username'] ?>" required>
    <input type="text" name="password" class="form-control mb-2" value="<?= $data['password'] ?>" required>
    <input type="text" name="nama" class="form-control mb-2" value="<?= $data['nama'] ?>" required>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="user_list.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
