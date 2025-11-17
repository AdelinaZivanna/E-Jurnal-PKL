<?php
include 'inc/config.php';
include 'inc/functions.php';
cek_login();
$user = get_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal    = $_POST['tanggal'];
  $jam_masuk  = $_POST['jam_masuk'];
  $jam_pulang = $_POST['jam_pulang'];
  $status     = $_POST['status'];
  $kegiatan   = $_POST['kegiatan'];

  $sukses = tambah_jurnal($user['id'], $tanggal, $jam_masuk, $jam_pulang, $status, $kegiatan);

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
  <title>Tambah Jurnal</title>
  <link rel="stylesheet" href="assets/css/bs.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="mb-4">Tambah Jurnal Harian</h2>
    <form action="tambah_jurnal.php" method="POST" class="card p-4 shadow-sm bg-white">
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Jam Masuk</label>
          <input type="time" name="jam_masuk" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Jam Pulang</label>
          <input type="time" name="jam_pulang" class="form-control">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Status Kehadiran</label>
        <select name="status" class="form-select" required>
          <option value="">Pilih Status</option>
          <option value="Hadir">Hadir</option>
          <option value="Izin">Izin</option>
          <option value="Sakit">Sakit</option>
          <option value="Libur">Libur</option>
        </select>
      <div class="mb-3">
        <label class="form-label">Kegiatan</label>
        <textarea name="kegiatan" class="form-control" rows="4" placeholder="Tuliskan kegiatan hari ini..."></textarea>
      </div>
      </div>
      <button type="submit" class="btn btn-success mb-3">Simpan</button>
      <a href="jurnal.php" class="btn btn-secondary w-100">Batal</a>
    </form>
  </div>
  <?php include 'inc/footer.php'; ?>
</body>
</html>