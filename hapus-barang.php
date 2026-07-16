<?php
session_start();

if(!isset($_SESSION['login'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
            alert('Perhatian Anda tidak memiliki akses ke halaman ini');
            document.location.href = 'mahasiswa.php';
          </script>";
    exit;
}

include 'config/app.php';

$id_barang = (int)($_GET['id_barang'] ?? 0);

if ($id_barang <= 0) {
    echo "<script>
            alert('ID barang tidak valid');
            document.location.href = 'index.php';
          </script>";
    exit;
}

if (delete_barang($id_barang) > 0) {
    echo "<script>
            alert('Data Berhasil Dihapus');
            document.location.href = 'index.php';
          </script>";
} else {
    echo "<script>
            alert('Data Gagal Dihapus');
            document.location.href = 'index.php';
          </script>";
}