<?php
session_start();

if (!isset($_SESSION['login'])) {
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

include 'layout/header.php';

if (!isset($_GET['id_mahasiswa']) || !is_numeric($_GET['id_mahasiswa'])) {
  header('Location: mahasiswa.php');
  exit;
}

$id_mahasiswa = (int) $_GET['id_mahasiswa'];
$rows = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");
if (empty($rows)) {
  header('Location: mahasiswa.php');
  exit;
}
$mahasiswa = $rows[0];

if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
} ?>

<div class="container mt-5">
 <h1> Ubah Data Mahasiswa</h1>
<hr>
<form action="ubah-mahasiswa.php?id_mahasiswa=<?php echo $id_mahasiswa; ?>" method="POST">

<input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
<input type="hidden" name="foto_lama" value="<?= $mahasiswa['foto']; ?>">

  <div class="mb-3">
    <label for="nama" class="form-label">Nama Mahasiswa</label>
    <input type="text" class="form-control" id="nama" name="nama" value="<?= $mahasiswa['nama']; ?>" required>
  </div>

  <div class="row">
    <div class="mb-3 col-6">
    <label for="prodi" class="form-label">Program Studi</label>
    <select name="prodi" id="prodi" class="form-control" required>
        <?php $prodi = $mahasiswa['prodi']; ?>
      <option value="Teknik Informatika" <?= $mahasiswa['prodi'] === 'Teknik Informatika' ? 'selected' : null ?>>Teknik Informatika</option>
      <option value="Teknik Mesin" <?= $mahasiswa['prodi'] === 'Teknik Mesin' ? 'selected' : null ?>>Teknik Mesin</option>
      <option value="Teknik Listrik" <?= $mahasiswa['prodi'] === 'Teknik Listrik' ? 'selected' : null ?> ?>>Teknik Listrik</option>
      </select>
     </div>

 

  <div class="mb-3 col-6">
    <label for="jk" class="form-label">Jenis Kelamin</label>
        <select name="jk" id="jk" class="form-control" required>
            <?php $jk = $mahasiswa['jk'];?>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki" <?= $jk == 'Laki-laki' ? 'selected' : null ?>>Laki-laki</option>
            <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null ?>>Perempuan</option>
        </select>
  </div>
  </div>
  
  <div class="mb-3">
    <label for="telepon" class="form-label">Telepon</label>
    <input type="number" class="form-control" id="telepon" name="telepon" value="<?= $mahasiswa['telepon']; ?>" required>
  </div>

    <div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea name="alamat" id="alamat"  ><?= $mahasiswa['alamat']; ?></textarea>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="<?= $mahasiswa['email']; ?>" required>
  </div>

  <div class="mb-3">
    <label for="foto" class="form-label">Foto</label>
    <input type="file" class="form-control" id="foto" name="foto...">
    <p>
        <small>gambar sebelumnya</small>
    </p>
    <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="" class="img-thumbnail img-preview mt-2 " width="100px">
  </div>

  <button type="submit" name="ubah" class="btn btn-primary">Ubah</button>
</form>
</div>

<?php include 'layout/footer.php'; ?>