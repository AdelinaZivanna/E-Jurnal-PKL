<?php
include 'inc/header.php';
include 'inc/config.php';
include 'inc/functions.php';
cek_login();
$user = get_user();
$id = $_GET['id'] ?? '';
$user_id = $user['id']; 
$jurnal = get_jurnal_by_id($id, $user_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal    = $_POST['tanggal'];
  $jam_masuk  = $_POST['jam_masuk'];
  $jam_pulang = $_POST['jam_pulang'];
  $status     = $_POST['status'];
  $kegiatan   = $_POST['kegiatan'];

  $sukses = update_jurnal($id, $user['id'], $tanggal, $jam_masuk, $jam_pulang, $status, $kegiatan);

  if ($sukses) {
    header('Location: jurnal.php');
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Jurnal</title>
  <link rel="stylesheet" href="assets/css/bs.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="mb-4">Edit Jurnal Harian</h2>
    <form method="POST" class="card p-4 shadow-sm bg-white">
      <input type="hidden" name="id" value="<?= $jurnal['id'] ?>">

      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required value="<?= $jurnal['tanggal'] ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Jam Masuk</label>
          <input type="time" name="jam_masuk" class="form-control" required value="<?= $jurnal['jam_masuk'] ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Jam Pulang</label>
          <input type="time" name="jam_pulang" class="form-control" required value="<?= $jurnal['jam_pulang'] ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Status Kehadiran</label>
        <select name="status" class="form-select">
          <option value="">Pilih Status</option>
          <option value="Hadir" <?= $jurnal['status'] === 'Hadir' ? 'selected' : '' ?>>Hadir</option>
          <option value="Izin" <?= $jurnal['status'] === 'Izin' ? 'selected' : '' ?>>Izin</option>
          <option value="Sakit" <?= $jurnal['status'] === 'Sakit' ? 'selected' : '' ?>>Sakit</option>
          <option value="Libur" <?= $jurnal['status'] === 'Libur' ? 'selected' : '' ?>>Libur</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Kegiatan</label>
        <textarea name="kegiatan" class="form-control" rows="4"><?= $jurnal['kegiatan'] ?></textarea>
      </div>

      <button type="submit" class="btn btn-warning w-100 mb-2">Update</button>
      <a href="jurnal.php" class="btn btn-secondary w-100">Batal</a>
    </form>
  </div>
  <?php include 'inc/footer.php'; ?>
</body>
</html>