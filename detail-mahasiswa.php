<?php
session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

include 'config/app.php'; 

$title = "Detail Data Mahasiswa";
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

include 'layout/header.php'; 
?>

<!-- 1. BUNGKUS UTAMA ADMINLTE (BIAR GAK KETUTUP SIDEBAR) -->
<div class="content-wrapper">
    <section class="content pt-4">
        <div class="container-fluid px-4">
            
            <!-- Judul Halaman -->
            <h1 class="mb-4">Data <?= htmlspecialchars($mahasiswa['nama']) ?></h1>
            
            <!-- Tabel Polosan Tanpa Card Outer -->
            <table class="table table-bordered table-striped bg-white w-100 mb-3">
                <tr>
                    <th width="25%">Nama</th>
                    <td>: <?= htmlspecialchars($mahasiswa['nama']) ?></td> 
                </tr>
                <tr>
                    <th>Program Studi</th>
                    <td>: <?= htmlspecialchars($mahasiswa['prodi']) ?></td> 
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>: <?= htmlspecialchars($mahasiswa['jk']) ?></td> 
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>: <?= htmlspecialchars($mahasiswa['telepon']) ?></td> 
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>: <?= strip_tags($mahasiswa['alamat']) ?></td> 
                </tr>
                <tr>
                    <th>Email</th>
                    <td>: <?= htmlspecialchars($mahasiswa['email']) ?></td> 
                </tr>
                <tr>
                    <th>Foto</th>
                    <td>
                        <div class="pt-1">: 
                            <img src="assets/img/<?= $mahasiswa['foto'] ?>" alt="foto" class="img-thumbnail ml-1" style="max-width: 180px; height: auto;">
                        </div>
                    </td> 
                </tr>
            </table>

            <!-- Tombol Kembali Polosan Kanan Bawah -->
            <div class="clearfix">
                <a href="mahasiswa.php" class="btn btn-secondary float-right">Kembali</a>
            </div>

        </div>
    </section>
</div>

<?php include 'layout/footer.php'; ?>