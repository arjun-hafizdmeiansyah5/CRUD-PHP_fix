<?php
session_start();

include 'config/app.php';

if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu dong');
        document.location.href = 'login.php';
    </script>";
    exit;
}

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Perhatian anda tidak punya hak akses!');
        document.location.href = 'index.php';
    </script>";
    exit;
}

$title = "Tambah Mahasiswa";
include 'layout/header.php';

if (isset($_POST['tambah'])) {
    if (create_mahasiswa($_POST) > 0) {
        echo "<script>
            alert('Data berhasil ditambahkan!');
            document.location.href = 'mahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal ditambahkan!');
            document.location.href = 'tambah-mahasiswa.php';
        </script>";
    }
}
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-plus-circle"></i> Tambah Data Mahasiswa</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Input Mahasiswa</h3>
                </div>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="nama">Nama Mahasiswa</label>
                            <input type="text" class="form-control" name="nama" id="nama" placeholder="Nama Mahasiswa" required>
                        </div>

                        <div class="row">
                            <div class="form-group mb-3 col-md-6">
                                <label for="prodi">Program Studi</label>
                                <select name="prodi" id="prodi" class="form-control" required>
                                    <option value="">-- Pilih Prodi --</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Teknik Mesin">Teknik Mesin</option>
                                    <option value="Teknik Listrik">Teknik Listrik</option>
                                    <option value="Teknik Listrik">Teknik Elektro</option>
                                </select>
                            </div>

                            <div class="form-group mb-3 col-md-6">
                                <label for="jk">Jenis Kelamin</label>
                                <select name="jk" id="jk" class="form-control" required>
                                    <option value="">-- Jenis Kelamin --</option>
                                    <option value="laki-laki">Laki-Laki</option>
                                    <option value="perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="telepon">Telepon</label>
                            <input type="number" class="form-control" name="telepon" id="telepon" placeholder="Telepon" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap..." required></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="foto">Foto <small class="text-muted">(Pilihan / Maks 2MB)</small></label>
                            <input type="file" class="form-control" name="foto" id="foto" accept="image/*">
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <a href="mahasiswa.php" class="btn btn-secondary mr-2"><i class="fas fa-undo"></i> Kembali</a>
                        <button type="submit" name="tambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php include 'layout/footer.php'; ?>