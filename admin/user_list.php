<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

$user = get_user();

$siswa = user_list_siswa();
$admin = user_list_admin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pengguna</title>
<link rel="stylesheet" href="../assets/css/bs.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="alert alert-info shadow-sm">
    Halo <strong><?php echo $user['nama'] ?></strong>, Selamat datang di halaman <strong>Jurnal Harian PKL</strong>
  </div>
<h4>Daftar Admin</h4>
<a href="user_add_admin.php" class="btn btn-outline-primary mb-2">Tambah Admin</a>
<table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
      <th>Username</th>
      <th>Password</th>
      <th>Nama</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($admin as $row): ?>
    <tr>
      <td><?php echo $row['username'] ?></td>
      <td><?php echo $row['password'] ?></td>
      <td><?php echo $row['nama'] ?></td>
      <td>
        <a href="user_edit_admin.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="user_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus admin ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<hr>

<h4>Daftar Siswa</h4>
<a href="user_add_siswa.php" class="btn btn-outline-success mb-2">Tambah Siswa</a>
<table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
      <th>Username</th>
      <th>Password</th>
      <th>Nama</th>
      <th>Asal Sekolah</th>
      <th>Kelas</th>
      <th>NIS</th>
      <th>Tempat PKL</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($siswa as $row): ?>
    <tr>
<td>
<a href="aktivitas.php?id=<?php echo $row['id'] ?>" class="text-decoration-none">
    <?php echo $row['username'] ?>
</a>
</td>
      <td><?php echo $row['password'] ?></td>
      <td><?php echo $row['nama'] ?></td>
      <td><?php echo $row['asal_sekolah'] ?></td>
      <td><?php echo $row['kelas'] ?></td>
      <td><?php echo $row['nis'] ?></td>
      <td><?php echo $row['tempat_pkl'] ?></td>
      <td>
        <a href="user_edit_siswa.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="user_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus siswa ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</div>
</body>
</html>
