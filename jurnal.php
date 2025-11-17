<?php
include 'inc/header.php';
include 'inc/config.php';
include 'inc/functions.php';
cek_login();
$user = get_user();

$filter = $_GET['filter'] ?? '';
$keyword = $_GET['keyword'] ?? '';

if ($filter && $keyword) {
  $user_id = get_user()['id'];
  $jurnals = cari_jurnal($user_id, $filter, $keyword);
} else {
  $jurnals = get_all_jurnal($user['id']);
}
?>

<div class="container mt-4">
  <div class="alert alert-info shadow-sm">
    Halo <strong><?php echo $user['nama'] ?></strong>, Selamat datang di halaman <strong>Jurnal Harian PKL</strong>
  </div>

  <h4 class="mt-4">Daftar Jurnal</h4>
  <a href="tambah_jurnal.php" class="btn btn-success mb-3">Tambah Jurnal</a>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
      <select name="filter" class="form-select" required>
        <option value="">Cari berdasarkan...</option>
        <option value="kegiatan" <?= $filter === 'kegiatan' ? 'selected' : '' ?>>Kegiatan</option>
        <option value="status" <?= $filter === 'status' ? 'selected' : '' ?>>Status Kehadiran</option>
      </select>
    </div>
    <div class="col-md-6">
      <input type="text" name="keyword" class="form-control" placeholder="Ketik kata kunci..." value="<?= $keyword ?>" required>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary mb-2">Cari</button>
      <a href="jurnal.php" class="btn btn-secondary mb-2">Reset</a>
    </div>
  </form>

  <table class="table table-bordered table-striped">
    <thead class="table-light">
      <tr>
        <th>Tanggal</th>
        <th>Masuk</th>
        <th>Pulang</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($jurnals) > 0): ?>
        <?php foreach ($jurnals as $jurnal): ?>
          <tr>
            <td>
              <a href="detail.php?id=<?= $jurnal['id'] ?>" class="text-decoration-none">
                <?= format_tanggal($jurnal['tanggal']) ?>
              </a>
            </td>
            <td><?= $jurnal['jam_masuk'] ?></td>
            <td><?= $jurnal['jam_pulang'] ?></td>
            <td><?= $jurnal['status'] ?></td>
            <td>
              <a href="edit.php?id=<?= $jurnal['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="hapus.php?id=<?= $jurnal['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus jurnal ini?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="5" class="text-center">Belum ada data jurnal</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <!-- <nav aria-label="Page navigation example">
  <ul class="pagination justify-content-center">
    <li class="page-item">
      <a class="page-link" href="#" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>
    <li class="page-item"><a class="page-link" href="#">1</a></li>
    <li class="page-item"><a class="page-link" href="#">2</a></li>
    <li class="page-item"><a class="page-link" href="#">3</a></li>
    <li class="page-item">
      <a class="page-link" href="#" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>
  </ul>
</nav> -->
</div>

<?php include 'inc/footer.php'; ?>