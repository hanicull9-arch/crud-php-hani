<?php

function select($query)
{
  global $db;
  $result = mysqli_query($db, $query);
  $rows = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
  }
  return $rows;

}

function create_barang($post)
{
  global $db;

  $nama = $post['nama'];
  $jumlah = $post['jumlah'];
  $harga = $post['harga'];
  $barcode = rand(1000000000, 9999999999); // Generate a random 10-digit barcode

  $query = "INSERT INTO barang VALUES ('', '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function update_barang($post)
{
  global $db;

  $id_barang = $post['id_barang'];
  $nama = $post['nama'];
  $jumlah = $post['jumlah'];
  $harga = $post['harga'];

  $query = "UPDATE barang SET nama='$nama', jumlah='$jumlah', harga='$harga' WHERE id_barang=$id_barang";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function delete_barang($id_barang)
{
  global $db;

  mysqli_query($db, "DELETE FROM barang WHERE id_barang = $id_barang");

  return mysqli_affected_rows($db);
}

function create_mahasiswa($post)
{
  global $db;

  $nama    = strip_tags($post['nama']);
  $prodi   = strip_tags($post['prodi']);
  $jk      = strip_tags($post['jk']);
  $telepon = strip_tags($post['telepon']);
  $alamat  = $post['alamat'];
  $email   = strip_tags($post['email']);
  $foto    = upload_file();

  if (!$foto) {
    return false;
  }

  $query = "INSERT INTO mahasiswa VALUES ('', '$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function upload_file()
{
  if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    echo "<script>
            alert('Terjadi kesalahan saat mengunggah file!');
          </script>";
    return false;
  }

  $nama_file = $_FILES['foto']['name'];
  $ukuran_file = $_FILES['foto']['size'];
  $tmp_name = $_FILES['foto']['tmp_name'];

  // cek apakah yang diupload adalah gambar
  $ekstensi_gambar_valid = ['jpg', 'jpeg', 'png'];
  $ekstensi_gambar = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
  if (!in_array($ekstensi_gambar, $ekstensi_gambar_valid)) {
    echo "<script>
            alert('Yang anda upload bukan gambar!');
          </script>";
    return false;
  }

  // cek jika ukurannya terlalu besar
  if ($ukuran_file > 2048000) {
    echo "<script>
            alert('Format File Tidak Valid');
            document.location.href = 'tambah-mahasiswa.php';
          </script>";
    return false;
  }

  // lolos pengecekan, gambar siap diupload
  $project_root = dirname(__DIR__);
  $target_dir = $project_root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR;

  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
  }

  $nama_file_baru = uniqid('img_', true) . '.' . $ekstensi_gambar;
  $tujuan = $target_dir . $nama_file_baru;

  if (!move_uploaded_file($tmp_name, $tujuan)) {
    echo "<script>
            alert('Gagal menyimpan foto ke folder tujuan!');
          </script>";
    return false;
  }

  return $nama_file_baru;
}

function delete_mahasiswa($id_mahasiswa)
{
  global $db;

  $foto = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
  unlink("assets/img/".$foto['foto']);
  

  mysqli_query($db, "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");

  return mysqli_affected_rows($db);
}


function update_mahasiswa($post)
{
  global $db;

  $nama    = strip_tags($post['nama']);
  $prodi   = strip_tags($post['prodi']);
  $jk      = strip_tags($post['jk']);
  $telepon = strip_tags($post['telepon']);
  $alamat  = $post['alamat'];
  $email   = strip_tags($post['email']);
  $fotolama    = strip_tags($post['foto_lama']);

  if ($_FILES['foto']['error'] === 4) {
    $foto = $fotolama;
  } else {
    $foto = upload_file();
  }

  $query = "UPDATE mahasiswa SET nama='$nama', prodi='$prodi', jk='$jk', telepon='$telepon', alamat='$alamat', email='$email', foto='$foto' WHERE id_mahasiswa=$id_mahasiswa";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function create_akun($post)
{
  global $db;

  $nama    = strip_tags($post['nama']);
  $username = strip_tags($post['username']);
  $email   = strip_tags($post['email']);
  $password = strip_tags($post['password']);
  $level   = strip_tags($post['level']);

  $password = password_hash($password, PASSWORD_DEFAULT);

  $query = "INSERT INTO akun VALUES ('', '$nama', '$username', '$email', '$password', '$level')";
  
  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function delete_akun($id_akun)
{
  global $db;

  mysqli_query($db, "DELETE FROM akun WHERE id_akun = $id_akun");

  return mysqli_affected_rows($db);
}

function update_akun($post)
{
  global $db;

  $id_akun = isset($post['id_akun']) ? (int)$post['id_akun'] : 0;
  $nama    = strip_tags($post['nama']);
  $username = strip_tags($post['username']);
  $email   = strip_tags($post['email']);
  $level   = strip_tags($post['level']);
  $password = trim($post['password'] ?? '');

  if ($password !== '') {
    $password = password_hash($password, PASSWORD_DEFAULT);
    $query = "UPDATE akun SET nama='$nama', username='$username', email='$email', password='$password', level='$level' WHERE id_akun=$id_akun";
  } else {
    $query = "UPDATE akun SET nama='$nama', username='$username', email='$email', level='$level' WHERE id_akun=$id_akun";
  }

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

