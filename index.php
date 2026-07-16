<?php
session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Login Dulu!!');
            document.location.href='login.php';
          </script>";
    exit;
}

if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
    echo "<script>
            alert('Perhatian Anda Tidak Punya Hak Akses!!');
            document.location.href='crud-modal.php';
          </script>";
    exit;
}

$title = 'Daftar Barang';
include 'layout/header.php';

$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");
?>

<div class="content-wrapper">
  <section class="content mt-4">
    <div class="container-fluid">

      <!-- Small boxes -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3>150</h3>
              <p>New Orders</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3>53%</h3>
              <p>Bounce Rate</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3>44</h3>
              <p>User Registrations</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-add"></i>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3>65</h3>
              <p>Unique Visitors</p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Judul -->
      <h1 class="mt-4">Data Barang</h1>
      <hr>

      <!-- Tombol -->
      <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-3">
        <i class="fas fa-plus"></i> Tambah Barang
      </a>

      <!-- Tabel -->
      <table class="table table-bordered table-striped" id="table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Barcode</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php $no = 1; ?>
          <?php foreach ($data_barang as $barang) : ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $barang['nama']; ?></td>
            <td><?= $barang['jumlah']; ?></td>
            <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>

            <td class="text-center">
              <img src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>&print=true">
            </td>

            <td>
              <?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?>
            </td>

            <td class="text-center">
              <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success btn-sm">
                Ubah
              </a>

              <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin Data Barang Akan Dihapus?');">
                Hapus
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div>
  </section>
</div>

<?php include 'layout/footer.php'; ?>