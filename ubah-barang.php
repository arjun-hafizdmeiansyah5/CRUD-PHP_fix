<?php

session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Ubah Akun';

// 1. Panggil aplikasi (termasuk database, controller, dan timezone)
include 'config/app.php';
include 'layout/header.php';

// 2. Ambil ID barang yang dikirim lewat URL (Link Edit)
$id_barang = (int)$_GET['id_barang'];

// 3. Ambil data barang spesifik berdasarkan ID-nya untuk ditampilkan di form
$barang = select("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

// 4. Proses ketika tombol Ubah Data diklik
if (isset($_POST['ubah'])) {
   if (update_barang($_POST) > 0) {
      echo "<script>
         alert('Data barang berhasil diubah!');
         document.location.href = 'index.php';
      </script>";
   } else {
      echo "<script>
         alert('Data gagal diubah atau tidak ada perubahan!');
         document.location.href = 'index.php';
      </script>";
   }
}
?>

<!-- FIX LAYOUT: Mengembalikan bungkusan content-wrapper manual agar grid AdminLTE terdorong ke kanan secara otomatis -->
<div class="content-wrapper">
    <div class="container pt-5">
        <h1>Ubah Data Barang</h1>
        <hr>
        
        <form action="" method="POST">        
            <!-- Input Hidden ID Barang untuk Logika Update -->
            <input type="hidden" name="id_barang" value="<?= $barang['id_barang']; ?>">

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($barang['nama']); ?>" placeholder="Nama Barang" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" value="<?= $barang['jumlah']; ?>" placeholder="Jumlah Barang" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="harga" name="harga" min="0" value="<?= $barang['harga']; ?>" placeholder="Harga Barang" required>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="ubah" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>