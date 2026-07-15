<?php

session_start();


if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu');
            document.location.href = 'login.php';
          </script>";
          exit;
}


if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
            alert('Anda Tak Punya Hak Akses');
            document.location.href = 'crud-modal.php';
          </script>";
          exit;
}

require 'config/app.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$activeWorkSheet = $spreadsheet->getActiveSheet();
$activeWorkSheet->setCellValue('A1', 'No');
$activeWorkSheet->setCellValue('B1', 'Nama');
$activeWorkSheet->setCellValue('C1', 'Prodi');
$activeWorkSheet->setCellValue('D1', 'Jenis Kelamin');
$activeWorkSheet->setCellValue('E1', 'Telepon');
$activeWorkSheet->setCellValue('F1', 'Email');
$activeWorkSheet->setCellValue('G1', 'Foto');

$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa ASC");

$no = 1;
$start = 3;

foreach ($data_mahasiswa as $row) {
    $activeWorkSheet->setCellValue('A' . $start, $no++)->getColumnDimension('A')->setAutoSize(true);
    $activeWorkSheet->setCellValue('B' . $start, $row['nama'])->getColumnDimension('B')->setAutoSize(true);
    $activeWorkSheet->setCellValue('C' . $start, $row['prodi'])->getColumnDimension('C')->setAutoSize(true);
    $activeWorkSheet->setCellValue('D' . $start, $row['jk'])->getColumnDimension('D')->setAutoSize(true);
    $activeWorkSheet->setCellValue('E' . $start, $row['telepon'])->getColumnDimension('E')->setAutoSize(true);
    $activeWorkSheet->setCellValue('F' . $start, $row['email'])->getColumnDimension('F')->setAutoSize(true);
    $activeWorkSheet->setCellValue('G' . $start, 'http://localhost/crud-php/assets/img/' . $row['foto'])->getColumnDimension('G')->setAutoSize(true);
    $start++;
}

//border excel

$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];

$border = $start - 1;

$activeWorkSheet->getStyle('A1:G' . $border)->applyFromArray($styleArray);

$writer = new Xlsx($spreadsheet);
$writer->save('Laporan Data Mahasiswa.xlsx');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Laporan Data Mahasiswa.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;


