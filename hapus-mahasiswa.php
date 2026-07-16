<?php

session_start();

if(!isset($_SESSION['login'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
            alert('Perhatian Anda tidak memiliki akses ke halaman ini');
            document.location.href = 'index.php';
          </script>";
    exit;
}

include 'config/app.php';

//menerima id mahasiswa yang dipilih pengguna
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

if (delete_mahasiswa($id_mahasiswa) > 0) {
    echo "<script>
    alert('Data Mahasiswa Berhasil Dihapus');
    document.location.href = 'mahasiswa.php';
    </script>";
} else {
    echo "<script>
    alert ('Data Mahasiswa Gagal Dihapus');
    document.location.href = 'mahasiswa.php';
    </script>";
}