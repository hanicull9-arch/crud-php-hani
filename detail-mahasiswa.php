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

$title = 'Detail Mahasiswa';

$id_mahasiswa = (int) $_GET['id_mahasiswa'];

$data_mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");
$mahasiswa = $data_mahasiswa[0];
$foto = !empty($mahasiswa['foto']) ? $mahasiswa['foto'] : '';
?>

<div class="container mt-5">
 <h1> Data Mahasiswa </h1>
 <hr>
<table class="table table-bordered table-striped">
    <tr>
    <td>
        Nama
    </td>
    <td>: <?= $mahasiswa['nama'];?></td>
</tr>

<tr>
    <td>
        Program Studi
    </td>
    <td>: <?= $mahasiswa['prodi'];?></td>
</tr>
<tr>
    <td>
        Jenis Kelamin

    </td>
    <td>: <?= $mahasiswa['jk'];?></td>
</tr>

<tr>
    <td>
        Telepon
    </td>
    <td>: <?= $mahasiswa['telepon'];?></td>
</tr>

<tr>
    <td>
        Alamat
    </td>
    <td>: <?= $mahasiswa['alamat'];?></td>
</tr>

<tr>
    <td>
        Email
    </td>
    <td>: <?= $mahasiswa['email'];?></td>
</tr>
<tr>
    <td width="50%" >Foto</td>
    <td>
        <?php if ($foto): ?>
            <a href="assets/img/<?= htmlspecialchars($foto) ?>" target="_blank">
                <img src="assets/img/<?= htmlspecialchars($foto) ?>" width="50%">
            </a>
        <?php else: ?>
            <span>Tidak ada foto</span>
        <?php endif; ?>
    </td>
</tr>
    
</tr>

  </table>

  <a href="mahasiswa.php" class="btn btn-secondary btn-sm" style="float: right ;">Kembali</a>
</div>


<?php include 'layout/footer.php'; ?>