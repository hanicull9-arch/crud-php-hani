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

require 'config/app.php';

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$activeSheet = $spreadsheet->getActiveSheet();
$activeSheet->setCellValue('A1', 'No');
$activeSheet->setCellValue('B1', 'Nama');
$activeSheet->setCellValue('C1', 'Prodi');
$activeSheet->setCellValue('D1', 'Jenis Kelamin');
$activeSheet->setCellValue('E1', 'Telepon');
$activeSheet->setCellValue('F1', 'Email');
$activeSheet->setCellValue('G1', 'Foto');

$data_mahasiswa = select("SELECT * FROM mahasiswa");

$no = 1;
$start = 2;

foreach ($data_mahasiswa as $row) {
    $activeSheet->setCellValue('A' . $start, $no++)->getColumnDimension('A')->setAutoSize(true);
    $activeSheet->setCellValue('B' . $start, $row['nama'])->getColumnDimension('B')->setAutoSize(true);
    $activeSheet->setCellValue('C' . $start, $row['prodi'])->getColumnDimension('C')->setAutoSize(true);
    $activeSheet->setCellValue('D' . $start, $row['jk'])->getColumnDimension('D')->setAutoSize(true);
    $activeSheet->setCellValue('E' . $start, $row['telepon'])->getColumnDimension('E')->setAutoSize(true);
    $activeSheet->setCellValue('F' . $start, $row['email'])->getColumnDimension('F')->setAutoSize(true);
    $activeSheet->setCellValue('G' . $start, 'http://localhost/crud-php/assets/img/' . $row['foto'])->getColumnDimension('G')->setAutoSize(true);
    $start++;
}

//border exel
$styleArray = [
    'borders' => [
        'allborders'=> [
            'borderStyle'=> \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ]
    ]
];

$border = $start - 1;
$activeSheet->getStyle('A2:G' . $border)->applyFromArray($styleArray);

$writer = new Xlsx($spreadsheet);
ob_end_clean(); // biar bersih

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Laporan Data Mahasiswa.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
exit;