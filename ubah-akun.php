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

// 2. Ambil ID akun yang dikirim lewat URL (Link Edit)
$id_akun = (int)$_GET['id_akun'];

// 3. Ambil data akun spesifik berdasarkan ID-nya untuk ditampilkan di form
$akun = select("SELECT * FROM akun WHERE id_akun = $id_akun")[0];

// 4. Proses ketika tombol Ubah Data diklik
if (isset($_POST['ubah'])) {
   if (update_akun($_POST) > 0) {
      echo "<script>
         alert('Data akun berhasil diubah!');
         document.location.href = 'crud-modal.php';
      </script>";
   } else {
      echo "<script>
         alert('Data gagal diubah atau tidak ada perubahan!');
         document.location.href = 'crud-modal.php';
      </script>";
   }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="card-title mb-0"><i class="fa-solid fa-user-pen me-2"></i>Ubah Data Akun</h5>
                </div>
                
                <form action="" method="POST">
                    <div class="card-body">
                        <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

                        <div class="mb-3">
                            <label App for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?= $akun['nama']; ?>" required>
                        </div> 

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= $akun['username']; ?>" required>
                        </div> 

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= $akun['email']; ?>" required>
                        </div> 

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                            <small class="text-muted d-block mt-1">*Jika password dikosongkan, sistem akan tetap memakai password lama.</small>
                        </div>

                        <div class="mb-3">
                            <label for="level" class="form-label">Level Akses</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">Pilih Level</option>
                                <option value="admin" <?= $akun['level'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="operator_barang" <?= $akun['level'] == 'operator_barang' ? 'selected' : ''; ?>>Operator Barang</option>
                                <option value="operator_mahasiswa" <?= $akun['level'] == 'operator_mahasiswa' ? 'selected' : ''; ?>>Operator Mahasiswa</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="card-footer text-end">
                        <a href="crud-modal.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" name="ubah" class="btn btn-warning"><i class="fa-solid fa-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php'; ?>