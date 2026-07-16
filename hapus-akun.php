<?php 

session_start();

if(!isset($_SESSION['login'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

if ($_SESSION['level'] != 1) {
    echo "<script>
            alert('Perhatian Anda tidak memiliki akses ke halaman ini');
            document.location.href = 'index.php';
          </script>";
    exit;
}

    include 'config/app.php';

    $id_akun = (int)($_GET['id_akun'] ?? 0);

    if (delete_akun($id_akun) > 0) {
        echo "<script>
                alert('Data Berhasil Dihapus');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Akun Gagal Dihapus');
                document.location.href = 'crud-modal.php';
              </script>";
    }