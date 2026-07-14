<?php

// 1. FIX TYPO: fungsi bawaan yang bener itu session_start(), bukan section_start()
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
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

// 2. FIX TYPO: konstanta bawaan PHP itu pakai dua underscore: __DIR__
require __DIR__ . '/vendor/autoload.php';
require 'config/app.php';

// 3. FIX: Namespace PHP itu pakai backslash (\), bukan slash (/) biasa
use Spipu\Html2Pdf\Html2Pdf;

$data_mahasiswa = select("SELECT * FROM mahasiswa");

// 4. FIX: string pembuka harus didefinisikan pakai (=) dulu sebelum digabung (.=), dan perbaiki tag pembuka tabel serta kutipnya
$content = '<style type="text/css">
    .gambar {
        width: 50px;
    }
    </style>

<page>
    <table border="1" cellspacing="0" cellpadding="5">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Foto</th>
        </tr>'; // Ditutup dulu stringnya di sini sebelum masuk ke logic PHP (foreach)

$no = 1;
foreach ($data_mahasiswa as $mahasiswa) {
    $content .= '<tr>
            <td>' . $no++ . '</td>
            <td>' . $mahasiswa['nama'] . '</td>
            <td>' . $mahasiswa['prodi'] . '</td>
            <td>' . $mahasiswa['jk'] . '</td>
            <td>' . $mahasiswa['telepon'] . '</td>
            <td>' . $mahasiswa['email'] . '</td>
            <td><img src="assets/img/' . $mahasiswa['foto'] . '" class="gambar"></td>
        </tr>';
}

$content .= '
    </table>
</page>';

// 5. FIX: Fungsi output ob_start() bawaan PHP, bukan db_start()
ob_start();

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
$html2pdf->output('Data Laporan Mahasiswa.pdf', 'D');
?>