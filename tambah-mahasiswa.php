<?php
session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu');
            document.location.href = 'login.php';
          </script>";
          exit;

}
 include 'layout/header.php';
if (isset($_POST['tambah'])) {
    if (create_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Ditambahkan');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Ditambahkan');
                document.location.href = 'index.php';
              </script>";
    }
} ?>

<div class="container mt-5">
 <h1> Tambah Data Mahasiswa</h1>
<hr>
<form action="tambah-mahasiswa.php" method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Mahasiswa</label>
    <input type="text" class="form-control" id="nama" name="nama" required>
  </div>
  <div class="row">
  <div class="mb-3 col-6">
    <label for="prodi" class="form-label">Program Studi</label>
    <select name="prodi" id="prodi" class="form-control" required>
      <option value="">-- Pilih Prodi --</option>
      <option value="Teknik Informatika">Teknik Informatika</option>
      <option value="Teknik Mesin">Teknik Mesin</option>
      <option value="Teknik Listrik">Teknik Listrik</option>
    </select>
  </div>
  <div class="mb-3 col-6">
    <label for="jk" class="form-label">Jenis Kelamin</label>
      <select name="jk" id="jk" class="form-control" required>
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
  </div>
</div>
  <div>
     <label for="" class="form-label">Telepon</label>
      <input type="text" class="form-control" id="telepon" name="telepon" required>
  </div>
  <div>
    <label for="alamat" class="form-label">Alamat</label>
      <textarea class="form-control" id="alamat" name="alamat" required></textarea>
  </div>
   <div>
     <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email"></input>
  </div>
  <div>
     <label for="foto" class="form-label">Foto</label>
      <input type="file" class="form-control" id="foto" name="foto" required onchange="previewImg()">
      <img src="" alt="" class="img-thumbnail mt-2" style="max-width: 200px">
  </div>

  <button type="submit" name="tambah" class="btn btn-primary">Submit</button>
</form>
</div>

<script>
function previewImg() {
  const foto = document.querySelector('#foto');
  const imgPreview = document.querySelector('.img-thumbnail');

  const fileFoto = new FileReader();
  fileFoto.readAsDataURL(foto.files[0]);

  fileFoto.onload = function(e) {
    imgPreview.src = e.target.result;
  }
}
</script>
<?php include 'layout/footer.php'; ?>