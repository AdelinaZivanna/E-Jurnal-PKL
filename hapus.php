<?php
include 'inc/config.php';
include 'inc/functions.php';
cek_login();
$user = get_user();

$id = $_GET['id'] ?? '';
$sukses = hapus_jurnal($id, $user['id']);

if ($sukses) {
  header('Location: jurnal.php');
  exit;
}