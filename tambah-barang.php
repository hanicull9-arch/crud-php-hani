<?php

session_start();

if (!isset($_SESSION['login'])) {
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

// Judul halaman
$title = 'Tambah Barang';

// Panggil header (CUKUP SEKALI)
require_once 'layout/header.php';

// Mengambil data barang
$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");

?>
<div class="content-wrapper">

<div class="container mt-5">
 <h1> Tambah Data Barang</h1>
<hr>
<form action="tambah.php" method="POST">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Barang</label>
    <input type="text" class="form-control" id="nama" name="nama" required>
  </div>
  <div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah Barang</label>
    <input type="text" class="form-control" id="jumlah" name="jumlah" required>
  </div>
  <div class="mb-3">
    <label for="harga" class="form-label">Harga Barang</label>
    <input type="text" class="form-control" id="harga" name="harga" required>
  </div>
<div class="d-flex justify-content-end">
  <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
</div>      
</form>
</div>

</div>

<?php
// Memanggil footer
include 'layout/footer.php';
?>