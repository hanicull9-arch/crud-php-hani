<?php

session_start();

if(!isset($_SESSION['login'])) {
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

require __DIR__.'/vendor/autoload.php';
require 'config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

$data_barang = select("SELECT * FROM mahasiswa");

$content = '<style type="text/css">.gambar { width: 50px; }</style>';

$content .= ' 
    <page>
         <table border="1" align="center">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Foto</th>
            </tr>';

            $no = 1;
            foreach ($data_barang as $row) {
             $content .= '
                <tr>
                    <td>'.$no++.'</td>
                    <td>'.$row['nama'].'</td>
                    <td>'.$row['prodi'].'</td>
                    <td>'.$row['jk'].'</td>
                    <td>'.$row['telepon'].'</td>
                    <td>'.$row['email'].'</td>
                    <td><img src="assets/img/'.$row['foto'].'" class="gambar"></td>
                </tr>';
            }
$content .= '
        </table>
    </page>';

ob_start();

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
$html2pdf->output('laporan-mahasiswa.pdf');