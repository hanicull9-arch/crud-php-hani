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

$title = 'Daftar Mahasiswa';

?>

<?php
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa ASC");
?>

<div class="container mt-5">
 <h1>Data Mahasiswa</h1>
 <hr>
 <a href="tambah-mahasiswa.php" class="btn btn-primary mb-3"><i class="fa-solid fa-circle-plus"></i> Tambah Data</a>
 <a href="download-excel-mahasiswa.php" class="btn btn-success mb-3"><i class="fa-solid fa-file-excel"></i> Download Excel</a>
 <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-3"><i class="fa-solid fa-file-pdf"></i> Download PDF</a>
<table id="example" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Prodi</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Telepon</th>
      <th>Email</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>   
            <?php
        $no = 1;
        foreach ($data_mahasiswa as $row) :
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['prodi']; ?></td>
            <td><?php echo $row['jk']; ?></td>
            <td><?php echo $row['telepon']; ?></td>
            <td><?php echo $row['email']; ?></td>
      <td width="16%" class="text-center">
        <a href="detail-mahasiswa.php?id_mahasiswa=<?php echo $row['id_mahasiswa']; ?>"  class="btn btn-secondary">Detail</a>
        <a href="ubah-mahasiswa.php?id_mahasiswa=<?php echo $row['id_mahasiswa']; ?>"  class="btn btn-success">Edit</a>
        <a href="hapus-mahasiswa.php?id_mahasiswa=<?php echo $row['id_mahasiswa']; ?>"  class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
      </td>
           </tr>
        <?php endforeach; ?>
         </tbody>
  </table>
</div>

<?php include 'layout/footer.php'; ?>