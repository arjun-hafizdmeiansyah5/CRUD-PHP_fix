<?php
session_start();

// 1. Cek apakah sudah login
if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
   exit;
}

// 2. WAJIB PANGGIL INI DULU sebelum melakukan pengecekan data
include 'config/app.php'; 

// 3. BARU CEK HAK AKSES
// Jika levelnya BUKAN admin DAN BUKAN operator_mahasiswa, tendang ke dashboard barang
if (!isset($_SESSION['login'])) {
   echo "<script>alert('Anda harus login terlebih dahulu!'); document.location.href = 'login.php';</script>";
   exit;
}

// FIX: Operator Barang dilarang masuk sini, dialihkan ke index.php
if ($_SESSION["level"] == 'operator_barang') {
   echo "<script>
      alert('Anda tidak punya akses ke Data Mahasiswa! Dialihkan ke Data Barang.');
      document.location.href = 'index.php';
    </script>";
   exit;
}

$title = 'Daftar Mahasiswa';
include 'layout/header.php'; 

$data_mahasiswa = select("SELECT * FROM mahasiswa");
?>

<div class="container mt-5">
    <h1>Data Mahasiswa</h1>
    <hr>
    
    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-3">Tambah Mahasiswa</a>
    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-3"><i class="fas fa-file-excel"></i> Download Excel</a>
    <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-3"><i class="fas fa-file-pdf"></i> Download PDF</a>
    
    <table id="tabel-mahasiswa" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th scope="col" class="text-center">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Prodi</th>
                <th scope="col">Jenis Kelamin</th>
                <th scope="col">Telepon</th>
                <th scope="col">Alamat</th>
                <th scope="col">Email</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            
            <?php if (!empty($data_mahasiswa)) : ?>
                <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                    <tr>                   
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $mahasiswa['nama']; ?></td>
                        <td><?= $mahasiswa['prodi']; ?></td>
                        <td><?= $mahasiswa['jk']; ?></td>
                        <td><?= $mahasiswa['telepon']; ?></td>
                        <td><?= $mahasiswa['alamat']; ?></td>
                        <td><?= $mahasiswa['email']; ?></td>
                        <td width="15%" class="text-center">
                            <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-info btn-sm">Detail</a>
                            <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-success btn-sm">Edit</a>
                            <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus data mahasiswa ini jir?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?> 
            <?php else : ?>
                <tr>
                    <td colspan="8" class="text-center">Data mahasiswa masih kosong.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
// 6. Tampilkan layout footer bawah
include 'layout/footer.php'; 
?>