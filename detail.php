<?php
include 'inc/header.php';

include 'inc/config.php';
include 'inc/functions.php';
cek_login();
$user = get_user();
$id = $_GET['id'] ?? '';
$jurnal = jurnal_detail($user['id'], $id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Kegiatan</title>
  <link rel="stylesheet" href="assets/css/bs.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card p-4 shadow-sm bg-white">
      <h4>Detail Kegiatan</h4>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Tanggal</label>
        <div class="col-sm-10">
          <input type="text" readonly class="form-control-plaintext" value="<?= format_tanggal($jurnal['tanggal']) ?>">
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Masuk</label>
        <div class="col-sm-10">
          <input type="text" readonly class="form-control-plaintext" value="<?= $jurnal['jam_masuk'] ?>">
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Pulang</label>
        <div class="col-sm-10">
          <input type="text" readonly class="form-control-plaintext" value="<?= $jurnal['jam_pulang'] ?>">
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Kegiatan</label>
        <div class="col-sm-10">
          <input type="text" readonly class="form-control-plaintext" value="<?= $jurnal['kegiatan'] ?>">
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Status</label>
        <div class="col-sm-10">
          <input type="text" readonly class="form-control-plaintext" value="<?= $jurnal['status'] ?>">
        </div>
      </div>

      <a href="jurnal.php" class="btn btn-secondary mb-3">Kembali</a>
    </div>
  </div>
  <?php include 'inc/footer.php'; ?>
</body>
</html>