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

include 'layout/header.php';

if (!isset($_GET['id_barang']) || !is_numeric($_GET['id_barang'])) {
  header('Location: index.php');
  exit;
}

$id_barang = (int) $_GET['id_barang'];
$rows = select("SELECT * FROM barang WHERE id_barang = $id_barang");
if (empty($rows)) {
  header('Location: index.php');
  exit;
}
$barang = $rows[0];

if (isset($_POST['ubah'])) {
    if (update_barang($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Diubah');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Diubah');
                document.location.href = 'index.php';
              </script>";
    }
} ?>

<div class="container mt-5">
 <h1> Ubah Data Barang</h1>
<hr>
<form action="ubah-barang.php?id_barang=<?php echo $id_barang; ?>" method="POST">

<input type="hidden" name="id_barang" value="<?= $barang['id_barang']; ?>">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Barang</label>
    <input type="text" class="form-control" id="nama" name="nama" value="<?= $barang['nama']; ?>" required>
  </div>
  <div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah Barang</label>
    <input type="text" class="form-control" id="jumlah" name="jumlah" value="<?= $barang['jumlah']; ?>" required>
  </div>
  <div class="mb-3">
    <label for="harga" class="form-label">Harga Barang</label>
    <input type="text" class="form-control" id="harga" name="harga" value="<?= $barang['harga']; ?>" required>
  </div>
  <button type="submit" name="ubah" class="btn btn-primary">Ubah</button>
</form>
</div>

<?php include 'layout/footer.php'; ?>