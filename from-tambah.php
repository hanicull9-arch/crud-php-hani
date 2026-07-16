<?php
require_once 'config/app.php';
require_once 'layout/header.php';

if (isset($_POST['tambah'])) {
    if (create_barang($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Ditambahkan');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Ditambahkan');
              </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Tambah Barang</h1>
    <hr>

    <form action="" method="post">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="text" class="form-control" name="jumlah" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Barang</label>
            <input type="text" class="form-control" name="harga" required>
        </div>

        <button type="submit" name="tambah" class="btn btn-primary float-end">Submit</button>
    </form>
</div>