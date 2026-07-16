<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Batasi akses sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Batasi akses berdasarkan level user
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$title = 'Daftar Barang';

include 'layout/header.php'; // pastikan ini sudah include app.php dan database.php

// Gunakan koneksi dari database.php
$conn = $db;
      if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
      }

// Fungsi hitung jumlah data
function jumlahData($conn, $tabel) {
    $result = $conn->query("SELECT COUNT(*) AS jumlah FROM $tabel");
    if ($result && $row = $result->fetch_assoc()) {
        return $row['jumlah'];
    } else {
        return 0;
    }
}

// Ambil data total
$jumlah_barang    = jumlahData($conn, 'barang');
$jumlah_mahasiswa = jumlahData($conn, 'mahasiswa');
$jumlah_pegawai   = jumlahData($conn, 'pegawai');
$jumlah_users     = jumlahData($conn, 'akun');

// Ambil data dari database untuk grafik (tanpa limit)
$query_grafik = $conn->query("SELECT nama, jumlah FROM barang ORDER BY jumlah DESC");

$labels = [];
$values = [];

while ($row = $query_grafik->fetch_assoc()) {
    $labels[] = $row['nama'];
    $values[] = (int)$row['jumlah'];
}

$labels_json = json_encode($labels);
$values_json = json_encode($values);

// Ambil data barang (dengan atau tanpa filter)
$jumlahDataPerhalaman = 10;
$halamanAktif = (isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1);

if (isset($_POST['filter'])) {
    $tgl_awal = strip_tags($_POST['tgl_awal'] . " 00:00:00");
    $tgl_akhir = strip_tags($_POST['tgl_akhir'] . " 23:59:59");

    $data_barang = select("SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC");
    
    // Saat filter aktif, tampilkan semua hasil filter tanpa paginasi
    $jumlahData = count($data_barang);
    $jumlahHalaman = 1;
} else {
    $jumlahData = count(select("SELECT * FROM barang"));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
    $awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;
    $data_barang = select("SELECT * FROM barang ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerhalaman");
}
?>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

     <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $jumlah_barang ?></h3>

                <p>Total Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
                <a href="index.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $jumlah_pegawai ?></h3>

                <p>Total Pegawai</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-tie"></i>
              </div>
                <a href="pegawai.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $jumlah_mahasiswa ?></h3>

                <p>Total Mahasiwa</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-graduate"></i>
              </div>
                <a href="mahasiswa.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?= $jumlah_users ?></h3>
                  
                <p>Total Akun</p>
              </div>
              <div class="icon">
                <i class="fas fa-user"></i>
              </div>
              <a href="akun.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
          
          <!-- /.row -->
        <!-- Grafik Line Chart per Jenis Kelamin -->
    <section class="content">
      <div class="container-fluid">
        <div class="card shadow-sm rounded">
          <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-chart-bar"></i> Grafik Barang Per Jumlah</h3>
          </div>
          <div class="card-body">
            <canvas id="barchart" height="80"></canvas>
          </div>
        </div>
      </div>
    </section>
   <!-- Grafik Bar -->
<div class="container" style="width: 60%; margin: 20px auto;">
    <canvas id="barchart" width="100" height="60"></canvas>
</div>
        <!-- grafik -->
        <br>
        <section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card shadow-sm rounded">
          <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="nav-icon fas fa-box"></i> Data Barang</h3>
          </div>
          <div class="card-body">
            <!-- Action Buttons -->
            <div class="mb-3">
              <a href="tambah-barang.php" class="btn btn-primary rounded-pill px-4 py-2" data-toggle="tooltip" title="Tambah Barang">
              Tambah Barang
              </a>
              <button type="button" class="btn btn-success rounded-pill px-4 py-2" data-toggle="modal" data-target="#modalFilter" data-toggle="tooltip" title="Filter Data">
                <i class="fas fa-search"></i> Filter Data
              </button>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover">
                <thead class="thead-light">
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
                  <?php foreach ($data_barang as $barang): ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= htmlspecialchars($barang['nama']); ?></td>
                      <td><?= htmlspecialchars($barang['jumlah']); ?></td>
                      <td>RP. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                      <td class="text-center">
                        <?php if (!empty($barang['barcode'])) : ?>
                          <img
                            src="barcode.php?text=<?= urlencode($barang['barcode']); ?>&codetype=code128&size=40&print=true"
                            alt="Barcode">
                        <?php else : ?>
                          Barcode kosong
                        <?php endif; ?>
                      </td>
                      <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
                      <td class="text-center">
                        <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success rounded-pill" data-toggle="tooltip" title="Ubah Data">
                          Ubah
                        </a>
                        <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-danger rounded-pill" onclick="return confirm('Yakin Data Barang Akan Dihapus?');" data-toggle="tooltip" title="Hapus Data">
                         Hapus
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation" class="mt-4">
              <ul class="pagination justify-content-center">
                <?php if ($halamanAktif > 1) : ?>
                  <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?>" aria-label="Previous">
                      <span aria-hidden="true">&laquo;</span>
                    </a>
                  </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                  <li class="page-item <?= $i == $halamanAktif ? 'active' : ''; ?>">
                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                  </li>
                <?php endfor; ?>

                <?php if ($halamanAktif < $jumlahHalaman) : ?>
                  <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?>" aria-label="Next">
                      <span aria-hidden="true">&raquo;</span>
                    </a>
                  </li>
                <?php endif; ?>
              </ul>
            </nav>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
    <!-- /.content -->
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <?php include 'layout/footer.php' ?>
         <!-- Modal Filter -->
    <div class="modal fade" id="modalFilter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="exampleModalLabel">Filter Data</h5>
            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
              <span arial-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="" method="post">
                  <div class="form-group">
                      <label for="tgl_awal">Tanggal Awal</label>
                      <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
                  </div>

                  <div class="form-group">
                      <label for="tgl_akhir">Tanggal Akhir</label>
                      <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-success btn-sm" name="filter">Submit</button>
                  </div>
              </form>
            </div>
        </div>
    </div>
  <!-- /.content-wrapper -->
              <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript">
  var ctx = document.getElementById("barchart").getContext("2d");

  var labels = <?= $labels_json ?>;
  var values = <?= $values_json ?>;

  // Generate warna otomatis sesuai jumlah data
  var baseColors = [
    '#29B0D0', '#2A516E', '#F07124', '#CBE0E3', '#979193', '#cccccc',
    '#e74c3c', '#2ecc71', '#9b59b6', '#f39c12', '#1abc9c', '#3498db'
  ];

  function getColors(count) {
    var bg = [], border = [];
    for (var i = 0; i < count; i++) {
      bg.push(baseColors[i % baseColors.length]);
      border.push(baseColors[i % baseColors.length]);
    }
    return { bg, border };
  }

  var colors = getColors(labels.length);

  var barChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: "Jumlah Barang",
        data: values,
        backgroundColor: colors.bg,
        borderColor: colors.border,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: true,
          position: 'top'
        }
      },
      scales: {
  y: {
    beginAtZero: true,
    suggestedMax: Math.max(40) + 10, 
    ticks: {
      precision: 0
    }
  },
  x: {
    ticks: {
      maxRotation: 45,
      minRotation: 0
    }
  }
}
    }
  });
</script>