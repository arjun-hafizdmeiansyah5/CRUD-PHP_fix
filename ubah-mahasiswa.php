<?php

session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

// ubah-mahasiswa.php
$title = 'Ubah Mahasiswa';

include 'config/app.php';
include 'layout/header.php';

// 1. Ambil id_mahasiswa dari parameter URL (?id_mahasiswa=1)
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// 2. Ambil data mahasiswa yang bersangkutan untuk ditampilkan di form input
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

// 3. Jika tombol Ubah Data diklik
if (isset($_POST['ubah'])) {
   if (update_mahasiswa($_POST) > 0) {
      echo "<script>
         alert('Data mahasiswa berhasil diubah!');
         document.location.href = 'mahasiswa.php';
      </script>";
   } else {
      echo "<script>
         alert('Data mahasiswa gagal/tidak ada yang diubah!');
         document.location.href = 'mahasiswa.php';
      </script>";
   }
}
?>

<div class="container mt-5">
    <h1>Ubah Data Mahasiswa</h1>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">Formulir Edit Mahasiswa</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
                        <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?= $mahasiswa['nama']; ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prodi" class="form-label">Program Studi</label>
                                <input type="text" class="form-control" id="prodi" name="prodi" value="<?= $mahasiswa['prodi']; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="jk" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jk" name="jk" required>
                                    <option value="Laki Laki" <?= $mahasiswa['jk'] == 'Laki Laki' ? 'selected' : ''; ?>>Laki Laki</option>
                                    <option value="Perempuan" <?= $mahasiswa['jk'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Telepon..." required value="<?= $mahasiswa['telepon']; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" id="alamat" rows="5"><?= $mahasiswa['alamat']; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email..." required value="<?= $mahasiswa['email']; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto..." onchange="previewImg()">
                        </div>

    
                        <div class="d-flex justify-content-between mt-4">
                            <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="ubah" class="btn btn-success">Ubah Data</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>