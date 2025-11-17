<?php
session_start();
include 'config.php';

function cek_login() {
    if (!isset($_SESSION['id'])) {
        header('Location: login.php');
        exit;
    }
}
 
function get_user() {
    global $conn;
    $id = $_SESSION['id'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    $result = mysqli_fetch_assoc($query);
    return $result;
}


function get_all_jurnal($user_id) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM jurnal WHERE user_id = $user_id ORDER BY tanggal DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

function get_jurnal_by_id($id, $user_id) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM jurnal WHERE id = $id AND user_id = '$user_id'");
    $jurnal = mysqli_fetch_assoc($query);

    if (is_array($jurnal)) {
        $result = $jurnal;
    } else {
        $result = array();
    }

    return $result;
}

function format_tanggal($tanggal) {
    return date('d-m-Y', strtotime($tanggal));
}

function tambah_jurnal($user_id, $tanggal, $jam_masuk, $jam_pulang, $status, $kegiatan) {
    global $conn;
    $query = "INSERT INTO jurnal (user_id, tanggal, jam_masuk, jam_pulang, status, kegiatan)
              VALUES ($user_id, '$tanggal', '$jam_masuk', '$jam_pulang', '$status', '$kegiatan')";
    $insert = mysqli_query($conn, $query);
    if ($insert = true){
        return true; 
    }
    else {
        return false;
    }
}

function jurnal_detail($user_id, $id) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM jurnal WHERE user_id = $user_id AND id = '$id'");
    $detail = mysqli_fetch_assoc($query);
    if (is_array($detail)){
        $result = $detail;
    } else {
        $result = array();
    }

    return $result;
}

function update_jurnal($id, $user_id, $tanggal, $jam_masuk, $jam_pulang, $status, $kegiatan) {
    global $conn;
    $query = "UPDATE jurnal SET tanggal = '$tanggal',jam_masuk = '$jam_masuk',jam_pulang = '$jam_pulang',status = '$status',kegiatan = '$kegiatan'WHERE id = $id AND user_id = $user_id";
    $update = mysqli_query($conn, $query);
    if ($update = true){
        return true;
    }
    else {
        return false;
    }
}


function hapus_jurnal($id, $user_id) {
    global $conn;
    $query = "DELETE FROM jurnal WHERE id = $id AND user_id = $user_id";
    $delete = mysqli_query($conn, $query);
    if ($delete = true){
        return true;
    }
    else {
        return false;
    }
}

function get_profil() {
    global $conn;
    $id = $_SESSION['id'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    $profil = mysqli_fetch_assoc($query);
    if (is_array($profil)){
        $result = $profil;
    } else {
        $result = array();
    }
    return $result;
}

function cari_jurnal($user_id, $filter, $keyword) {
    global $conn;

    if ($filter === 'kegiatan') {
        $query = mysqli_query($conn, "SELECT * FROM jurnal WHERE user_id = $user_id AND kegiatan LIKE '%$keyword%' ORDER BY tanggal DESC");
    } elseif ($filter === 'status') {
        $query = mysqli_query($conn, "SELECT * FROM jurnal WHERE user_id = $user_id AND status LIKE '%$keyword%' ORDER BY tanggal DESC");
    } else {
        $query = mysqli_query($conn, "SELECT * FROM jurnal WHERE user_id = $user_id ORDER BY tanggal DESC");
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    return $data;
}

// function user_list() {
//   global $conn;
//   $query = mysqli_query($conn, "SELECT * FROM users ORDER BY nama ASC");
//   $data = [];

//   while ($row = mysqli_fetch_assoc($query)) {
//     $data[] = $row;
//   }

//   return $data;
// }

function user_list_siswa() {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) $data[] = $row;
    return $data;
}

function user_list_admin() {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM users WHERE role='admin'");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) $data[] = $row;
    return $data;
}

function get_user_by_id($id) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    return mysqli_fetch_assoc($query);
}

function update_user_admin($id, $username, $password, $nama) {
    global $conn;
    $query = "UPDATE users SET username='$username', password='$password', nama='$nama' WHERE id=$id";
    $update = mysqli_query($conn, $query);
    if ($update = true){
        return true;
    }
    else {
        return false;
    }
}

function update_user($id, $username, $password, $nama, $asal_sekolah, $kelas, $nis, $tempat_pkl) {
  global $conn;
  $query = "UPDATE users SET username = '$username', password = '$password', nama = '$nama', asal_sekolah = '$asal_sekolah', kelas = '$kelas', nis = '$nis', tempat_pkl = '$tempat_pkl' WHERE id = $id";
  $update = mysqli_query($conn, $query);
    if ($update = true){
        return true;
    }
    else {
        return false;
    }
}

// function tambah_user($username, $password, $nama, $asal_sekolah, $kelas, $nis, $tempat_pkl, $role = 'siswa') {
//     global $conn;

//     if ($role === 'admin') {
//     $query = "INSERT INTO users (username, password, nama, role)
//                 VALUES ('$username', '$password', '$nama', '$role')";
//     } 

//     $query = "INSERT INTO users (username, password, nama, asal_sekolah, kelas, nis, tempat_pkl, role)
//               VALUES ('$username', '$password', '$nama', '$asal_sekolah', '$kelas', '$nis', '$tempat_pkl', '$role')";

//     $tambah = mysqli_query($conn, $query);

//     if ($tambah) {
//         return true;
//     } else {
//         return false;
//     }
// }

function tambah_user($username, $password, $nama, $asal_sekolah = '', $kelas = '', $nis = '', $tempat_pkl = '', $role = 'siswa') {
    global $conn;

    if ($role === 'admin') {
        $query = "INSERT INTO users (username, password, nama, role)
                  VALUES ('$username', '$password', '$nama', '$role')";
    } else {
        $query = "INSERT INTO users (username, password, nama, asal_sekolah, kelas, nis, tempat_pkl, role)
                  VALUES ('$username', '$password', '$nama', '$asal_sekolah', '$kelas', '$nis', '$tempat_pkl', '$role')";
    }

    $tambah = mysqli_query($conn, $query);

    if ($tambah) {
        return true;
    } else {
        return false;
    }
}





function hapus_user($id) {
    global $conn;
    $query = "DELETE FROM users WHERE id = $id";
    $delete = mysqli_query($conn, $query);
        if ($delete = true){
        return true;
    }
    else {
        return false;
    }
}
?>
