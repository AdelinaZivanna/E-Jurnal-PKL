<?php
include '../inc/config.php';
include '../inc/functions.php';
include '../inc/keluar.php';
cek_login();

if (!isset($_GET['id'])) {
    header("Location: user_list.php");
    exit;
}

$id = $_GET['id'];
hapus_user($id);

header("Location: user_list.php");
exit;
?>
