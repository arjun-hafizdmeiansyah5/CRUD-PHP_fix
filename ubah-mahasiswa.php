<?php
session_start();

// Membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Silakan login terlebih dahulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// Membatasi hak akses user (Level 1: Admin, Level 2 / 3)
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2 && $_SESSION['level'] != 3) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses!');
            document.location.href = 'index.php';
          </script>";
    exit;
}

$title = "Ubah Mahasiswa";

include 'config/app.php';

if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}

include 'layout/header.php';

// Mengambil id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// Query ambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

?>

<!-- LAYOUT ADMINLTE 3 -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-edit"></i> Ubah Data Mahasiswa</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Data</h3>
                </div>
                <div class="card-body">
                    
                    <form action="" method="post" enctype="multipart/form-data">
                        <!-- Input Hidden ID & Foto Lama -->
                        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa'] ?>">
                        <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto'] ?>">

                        <div class="form-group mb-3">
                            <label for="nama" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..." required value="<?= $mahasiswa['nama'] ?>">   
                        </div>

                        <div class="row">
                            <!-- PROGRAM STUDI (Sudah Sinkron dengan Form Tambah) -->
                            <div class="form-group mb-3 col-md-6">
                                <label for="prodi" class="form-label">Program Studi</label>
                                <select name="prodi" id="prodi" class="form-control" required>
                                    <?php $prodi = $mahasiswa['prodi']; ?>
                                    <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' : ''; ?>>Teknik Informatika</option>
                                    <option value="Teknik Mesin" <?= $prodi == 'Teknik Mesin' ? 'selected' : ''; ?>>Teknik Mesin</option>
                                    <option value="Teknik Listrik" <?= $prodi == 'Teknik Listrik' ? 'selected' : ''; ?>>Teknik Listrik</option>
                                    <option value="Teknik Elektro" <?= $prodi == 'Teknik Elektro' ? 'selected' : ''; ?>>Teknik Elektro</option>
                                </select>
                            </div>

                            <!-- JENIS KELAMIN (Sudah Sinkron Huruf Kecil & Case Insensitive) -->
                            <div class="form-group mb-3 col-md-6">
                                <label for="jk" class="form-label">Jenis Kelamin</label>
                                <select name="jk" id="jk" class="form-control" required>
                                    <?php $jk = strtolower($mahasiswa['jk']); ?>
                                    <option value="laki-laki" <?= ($jk == 'laki-laki' || $jk == 'laki-laki') ? 'selected' : ''; ?>>Laki-Laki</option>
                                    <option value="perempuan" <?= ($jk == 'perempuan' || $jk == 'perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Nomor Telepon..." required value="<?= $mahasiswa['telepon'] ?>">
                        </div>

                        <!-- ⚡ FIX: Alamat Lama Sekarang Muncul Di Textarea -->
                        <div class="form-group mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap..." required><?= $mahasiswa['alamat']; ?></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email..." required value="<?= $mahasiswa['email'] ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label for="foto" class="form-label">Foto <small class="text-muted">(Pilih file baru jika ingin mengganti)</small></label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" onchange="previewImage()">
                            
                            <div class="mt-3">
                                <small class="text-muted d-block mb-1">Gambar saat ini / Pratinjau:</small>
                                <img src="assets/img/<?= $mahasiswa['foto'] ?>" alt="foto" class="img-thumbnail img-preview" style="max-width: 150px; height: auto;">
                            </div>
                        </div>

                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="mahasiswa.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" name="ubah" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'layout/footer.php'; ?>

<!-- ⚡ SCRIPT JAVASCRIPT PREVIEW GAMBAR INSTAN SAAT DIpILIH -->
<script>
function previewImage() {
    const foto = document.querySelector('#foto');
    const imgPreview = document.querySelector('.img-preview');

    const fileFoto = new FileReader();
    fileFoto.readAsDataURL(foto.files[0]);

    fileFoto.onload = function(e) {
        imgPreview.src = e.target.result;
    }
}
</script>