<?php
session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}
// tambah-mahasiswa.php
$title = 'Tambah Mahasiswa';

include 'config/app.php';
include 'layout/header.php';

if (isset($_POST['tambah'])) {
   if (create_mahasiswa($_POST) > 0) {
      echo "<script>
         alert('Data mahasiswa berhasil ditambahkan!');
         document.location.href = 'mahasiswa.php';
      </script>";
   } else {
      echo "<script>
         alert('Data mahasiswa gagal ditambahkan!');
         document.location.href = 'mahasiswa.php';
      </script>";
   }
}
?>

<div class="container mt-5">
    <h1>Tambah Data Mahasiswa</h1>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Formulir Mahasiswa Baru</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prodi" class="form-label">Prodi</label>
                                <input type="text" class="form-control" id="prodi" name="prodi" placeholder="Contoh: Teknik Informatika" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="jk" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jk" name="jk" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki Laki">Laki Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Telepon..." required>
                        </div>

                       <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea
                                class="ckeditor"
                                id="alamat"
                                name="alamat"
                                rows="5">
                            </textarea>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email..." required>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto" onchange="previewImg()">
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="tambah" class="btn btn-primary">Simpan Data</button>
                        </div>

                    </form>
                </div>

                <script>
                    function previewImage() {
                        const foto = document.querySelector('#foto');
                        const imgPreview = document.querySelector('.img-preview');

                        // Pastikan ada file yang dipilih sebelum membaca data URL
                        if (foto.files && foto.files[0]) {
                            const fileFoto = new FileReader();
                            fileFoto.readAsDataURL(foto.files[0]);

                            fileFoto.onload = (e) => {
                                imgPreview.src = e.target.result;
                                imgPreview.alt = "Pratinjau Foto";
                            }
                        }
                    }
                </script>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>