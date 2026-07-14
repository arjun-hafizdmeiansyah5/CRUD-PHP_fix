<?php

session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

if ($_SESSION['level'] !== 'admin' && $_SESSION['level'] !== 'operator_mahasiswa') {
    echo "<script>
        alert('Anda tidak punya hak akses');
        document.location.href = 'mahasiswa.php'; // Balikin ke halaman utama mahasiswa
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
$activeSheet->setCellValue('C1', 'Program Studi');
$activeSheet->setCellValue('D1', 'Jenis Kelamin');
$activeSheet->setCellValue('E1', 'Telepon');
$activeSheet->setCellValue('F1', 'Email');
$activeSheet->setCellValue('G1', 'Foto');

$data_mahasiswa = select("SELECT * FROM mahasiswa");

$no = 1;
$start = 3;

foreach ($data_mahasiswa as $mahasiswa) {
    $activeSheet->setCellValue('A' . $start, $no);
    $activeSheet->setCellValue('B' . $start, $mahasiswa['nama']);
    $activeSheet->setCellValue('C' . $start, $mahasiswa['prodi']);
    $activeSheet->setCellValue('D' . $start, $mahasiswa['jk']);
    $activeSheet->setCellValue('E' . $start, $mahasiswa['telepon']);
    $activeSheet->setCellValue('F' . $start, $mahasiswa['email']);
    $activeSheet->setCellValue('G' . $start, 'http://localhost/assests/img/' . $mahasiswa['foto'])->getColumnDimension('G')->setAutoSize(true);
    
    $no++;
    $start++;
}

$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];

$border = $start - 1;

$activeSheet->getStyle('A1:G' . $border)->applyFromArray($styleArray);

$writer = new Xlsx($spreadsheet);
$writer->save('Data Laporan Mahasiswa.xlsx');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Data Laporan Mahasiswa.xlsx"');
readfile('data laporan mahasiswa.xlsx');
unlink('data laporan Mahasiswa.xlsx');

?>