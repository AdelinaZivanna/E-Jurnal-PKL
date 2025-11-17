<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

$id_siswa = $_GET['id'];
$siswa = get_user_by_id($id_siswa);

if (!$siswa) {
    header("Location: user_list.php");
    exit;
}

$jurnals = get_all_jurnal($id_siswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aktivitas Siswa</title>
    <link rel="stylesheet" href="assets/css/bs.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h4>Aktivitas Siswa - <?= htmlspecialchars($siswa['nama']) ?></h4>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
                <th>Kegiatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($jurnals) > 0): ?>
                <?php foreach($jurnals as $jurnal): ?>
                    <tr>
                        <td><?= format_tanggal($jurnal['tanggal']) ?></td>
                        <td><?= $jurnal['jam_masuk'] ?></td>
                        <td><?= $jurnal['jam_pulang'] ?></td>
                        <td><?= $jurnal['status'] ?></td>
                        <td><?= $jurnal['kegiatan'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data jurnal</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="user_list.php" class="btn btn-secondary mt-3">Kembali</a>
</div>
</body>
</html>
