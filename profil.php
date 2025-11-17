<?php
include 'keluar2.php';
include 'inc/config.php';
include 'inc/functions.php';
cek_login();
$user = get_user(); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil</title>
  <link rel="stylesheet" href="assets/css/bs.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="mb-4">Data Siswa</h2>
    <div class="card p-4 shadow-sm">
      <p><strong>Nama Lengkap :</strong> <?= $user['nama'] ?></p>
      <p><strong>Asal Sekolah :</strong> <?= $user['asal_sekolah'] ?></p>
      <p><strong>Kelas :</strong> <?= $user['kelas'] ?></p>
      <p><strong>NIS :</strong> <?= $user['nis'] ?></p>
      <p><strong>Tempat PKL:</strong> <?= $user['tempat_pkl'] ?></p>
      <a href="jurnal.php" class="btn btn-secondary">Kembali Ke Dashboard</a>
    </div>
  </div>
  <?php include 'inc/footer.php'; ?>
</body>
</html>