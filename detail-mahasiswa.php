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

<div class="container mt-5">
    <h1>Data <?= $mahasiswa['nama'] ?></h1>
    <hr>
    
    <table id="tabel-mahasiswa-detail" class="table table-bordered table-striped">
        <tr>
            <th width="30%">Nama</th>
            <td><?= $mahasiswa['nama'] ?></td> 
        </tr>
        <tr>
            <th>Program Studi</th>
            <td><?= $mahasiswa['prodi'] ?></td> 
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td><?= $mahasiswa['jk'] ?></td> 
        </tr>
        <tr>
            <th>Telepon</th>
            <td><?= $mahasiswa['telepon'] ?></td> 
        </tr>
        <tr>
            <th>Alamat</th>
            <td><?= $mahasiswa['alamat'] ?></td> 
        </tr>
        <tr>
            <th>Email</th>
            <td><?= $mahasiswa['email'] ?></td> 
        </tr>
        <tr>
            <th>Foto</th>
            <td><img src="assets/img/<?= $mahasiswa['foto'] ?>" alt="foto" class="img-thumbnail" width="150"></td> 
        </tr>
    </table>

    <a href="mahasiswa.php" class="btn btn-secondary" style="float: right;">Kembali</a>
</div>

<?php include 'layout/footer.php'; ?>