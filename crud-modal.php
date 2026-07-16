<?php
session_start();
$title = "Data akun";

if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2 && $_SESSION['level'] != 3) {
    $redirect_page = 'login.php';
    echo "<script>
            alert('Perhatian Anda tidak memiliki akses ke halaman ini');
            document.location.href = '$redirect_page';
          </script>";
    exit;
}

include 'layout/header.php';

$data_akun = select("SELECT * FROM akun ");
$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun =$id_akun");

if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    }
} 

if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}
?>

<div class="container mt-5">
  <h1>Data akun</h1>
  <hr>

  <?php if ($_SESSION['level'] == 1) : ?>
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="fa-solid fa-circle-plus"></i> Tambah Data
    </button>
  <?php endif; ?>

  <table id="example" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th scope="col">No</th>
        <th scope="col">Nama</th>
        <th scope="col">Username</th>
        <th scope="col">Email</th>
        <th scope="col">Password</th>
        <th scope="col">Aksi</th>
      </tr>
    </thead>
    <tbody>
<?php
$no = 1;

if ($_SESSION['level'] == 1) {

    foreach ($data_akun as $row) {
?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>Password Ter-enkripsi</td>
            <td class="text-center">
                <button type="button" class="btn btn-success btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#ubahModal<?= $row['id_akun']; ?>">
                    Ubah
                </button>

                <button type="button" class="btn btn-danger btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#hapusModal<?= $row['id_akun']; ?>">
                    Hapus
                </button>
            </td>
        </tr>
<?php
    }

} else {
?>
        <tr>
            <td>1</td>
            <td><?= $data_bylogin[0]['nama']; ?></td>
            <td><?= $data_bylogin[0]['username']; ?></td>
            <td><?= $data_bylogin[0]['email']; ?></td>
            <td>Password Ter-enkripsi</td>
            <td class="text-center">
                <button type="button" class="btn btn-success btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#ubahModal<?= $data_bylogin[0]['id_akun']; ?>">
                    Ubah
                </button>
            </td>
        </tr>
<?php
}
?>
</tbody>
  </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    <div class="modal-body">
      <form method="post">
      <div class="mb-3">
       <label>Nama</label>  
       <input type="text" class="form-control" name="nama">
      </div>

      <div class="mb-3">
        <label>Username</label>
        <input type="text" class="form-control" name="username">
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control" name="email">
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" class="form-control" name="password">
    </div>

    <div class="mb-3">
        <label for="level">Level</label>
        <select name="level" id="level" class="form-control" required>
          <option value="">-- Pilih Level --</option>
          <option value="1">Admin</option>
          <option value="2">Operator Barang</option>
          <option value="3">Operator Mahasiswa</option>
        </select>
      </div>
      
    </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
      </div>
        </form>
    </div>
  </div>
</div>

<!-- Modal Ubah -->
<?php foreach ($data_akun as $row) : ?>
  <div class="modal fade" id="ubahModal<?= $row['id_akun']; ?>" tabindex="-1" aria-labelledby="ubahModalLabel<?= $row['id_akun']; ?>" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="ubahModalLabel<?= $row['id_akun']; ?>">Ubah Akun</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form method="post">
            <input type="hidden" name="id_akun" value="<?= $row['id_akun']; ?>">
            <div class="mb-3">
              <label>Nama</label>
              <input type="text" class="form-control" name="nama" value="<?= $row['nama']; ?>" required>
            </div>
            <div class="mb-3">
              <label>Username</label>
              <input type="text" class="form-control" name="username" value="<?= $row['username']; ?>" required>
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" class="form-control" name="email" value="<?= $row['email']; ?>" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" class="form-control" name="password" required>
            </div>

            <?php if ($_SESSION['level'] == 1) : ?>
            <div class="mb-3">
              <label for="level<?= $row['id_akun']; ?>">Level</label>
              <select name="level" id="level<?= $row['id_akun']; ?>" class="form-control" required>
                <option value="">-- Pilih Level --</option>
                <option value="1" <?= $row['level'] == 1 ? 'selected' : ''; ?>>Admin</option>
                <option value="2" <?= $row['level'] == 2 ? 'selected' : ''; ?>>Operator Barang</option>
                <option value="3" <?= $row['level'] == 3 ? 'selected' : ''; ?>>Operator Mahasiswa</option>
              </select>
            </div>

            <?php else : ?>
              <input type="hidden" name="level" value="<?= $row['level']; ?>">
            <?php endif; ?>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
          <button type="submit" name="ubah" class="btn btn-success">Ubah</button>
        </div>
          </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<!-- Modal Hapus -->
<?php foreach ($data_akun as $row) : ?>
  <div class="modal fade" id="hapusModal<?= $row['id_akun']; ?>" tabindex="-1" aria-labelledby="hapusModalLabel<?= $row['id_akun']; ?>" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="hapusModalLabel<?= $row['id_akun']; ?>">Hapus Akun</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Yakin ingin menghapus akun <strong><?= $row['nama']; ?></strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
          <a href="hapus-akun.php?id_akun=<?= $row['id_akun']; ?>" class="btn btn-danger">Hapus</a>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php include 'layout/footer.php'; ?>