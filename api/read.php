<?php

header('content-type: application/json');

require '../config/app.php';

// ambil data dari database
$data = select("SELECT * FROM barang");

// ubah ke JSON
echo json_encode([
    'data_barang' => $data
]);