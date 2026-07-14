<?php
session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Tambah Barang'; // FIX: Kemarin tertulis tambah mahasiswa

include 'config/app.php';
include 'layout/header.php';

if (isset($_POST['tambah'])) {
   if (create_barang($_POST) > 0) {
      echo "<script>
         alert('Data berhasil ditambahkan!');
         document.location.href = 'index.php';
      </script>";
   } else {
      echo "<script>
         alert('Data gagal ditambahkan!');
         document.location.href = 'index.php';
      </script>";
   }
}
?>

<div class="container mt-5">
    <h1>Tambah Data Barang</h1>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Tambah Data Barang </h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Barang" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" placeholder="Jumlah Barang" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" placeholder="Harga Barang" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="tambah" class="btn btn-primary">Simpan Data</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>