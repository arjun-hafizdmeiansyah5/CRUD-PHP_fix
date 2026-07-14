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

// 2. WAJIB PANGGIL INI DULU agar fungsi database & controller bisa dibaca sistem!
include 'config/app.php'; 

// 3. BARU CEK HAK AKSES (Gunakan string level sesuai isi database kamu)
// Jika levelnya BUKAN admin DAN BUKAN operator_barang, tendang keluar!


// FIX: Kalau operator mahasiswa nekat masuk sini, arahkan ke halaman hak aksesnya
if ($_SESSION["level"] == 'operator_mahasiswa') {
   echo "<script>
      alert('Akses ditolak! Anda tidak punya hak akses ke Data Barang.');
      document.location.href = 'mahasiswa.php';
    </script>";
   exit;
}

$title = 'Daftar Barang';
include 'layout/header.php';

// Fungsi select() sekarang dijamin aman dan tidak akan fatal error lagi
$data_barang = select("SELECT * FROM barang"); 
?>
<div class="container mt-5">
    <h1>Data Barang</h1>
    <hr>
    
    <a href="tambah-barang.php" class="btn btn-primary mb-3"><i class="fa-solid fa-user-plus"></i>
     Tambah Data</a>
    
   <table id="tabel-barang" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th scope="col">no</th>
                <th scope="col">Nama</th>
                <th scope="col">jumlah</th>
                <th scope="col">harga</th>
                <th scope="col">barcode</th>
                <th scope="col">tanggal</th>
                <th scope="col">aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            
            <?php if (!empty($data_barang)) : ?>
                <?php foreach ($data_barang as $barang) : ?>
                    <tr>                   
                        <td><?= $no++; ?></td>
                        <td><?= $barang['nama']; ?></td>
                        <td><?= $barang['jumlah']; ?></td>
                        <td>Rp<?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <img alt="barcode" src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>&print=true" />
                        </td>
                        <td><?= date('d/m/Y | H:i:s', strtotime($barang['tanggal'])); ?></td>
                        <td width="15%" class="text-center">
                            <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success">Ubah</a>
                            <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus data barang ini jir?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?> 
            <?php else : ?>
                <tr>
                    <td colspan="6" class="text-center">Data barang masih kosong.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'layout/footer.php'; ?>