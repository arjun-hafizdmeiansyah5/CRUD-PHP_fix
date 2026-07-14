<?php
session_start();

// 1. Cek dulu apakah sudah login
if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
   exit;
}

// 2. KUNCI HALAMAN: Harus paling atas sebelum include apa pun agar langsung ditendang
if ($_SESSION["level"] !== 'admin') {
   echo "<script>
      alert('Akses ditolak! Halaman ini hanya untuk Admin.');
      document.location.href = 'index.php';
    </script>";
   exit;
}

// 3. Kalau dia lolos (berarti dia benar Admin), baru panggil config & layout
include 'config/app.php';
$title = 'Daftar Akun';
include 'layout/header.php';

// ... sisa kode tabel dan modal ke bawah
$data_akun = select("SELECT * FROM akun"); // Penamaan diubah menjadi data_akun agar rapi

if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
            alert('Data akun berhasil ditambahkan!');
            document.location.href = 'crud-modal.php';
        </script>";
    } else {
        echo "<script>
            alert('Data akun gagal ditambahkan!');
            document.location.href = 'crud-modal.php';
        </script>";
    }
}

if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
            alert('Data akun berhasil diubah!');
            document.location.href = 'crud-modal.php';
        </script>";
    } else {
        echo "<script>
            alert('Data akun gagal diubah atau tidak ada perubahan!');
            document.location.href = 'crud-modal.php';
        </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Data Akun</h1>
    <hr>
    
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        Tambah Data
    </button>
        
    <table id="tabel-akun" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th scope="col" class="text-center" width="5%">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Level</th>
                <th scope="col" class="text-center" width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($data_akun as $akun) : ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $akun['nama']; ?></td>
                    <td><?= $akun['username']; ?></td>
                    <td><?= $akun['email']; ?></td>
                    <td><?= ucfirst(str_replace('_', ' ', $akun['level'])); ?></td>        
                    <td class="text-center">
                        <button type="button" class="btn btn-warning btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun']; ?>"><i class="fa-solid fa-pen-to-square"></i> Ubah</button>
                        <button type="button" class="btn btn-danger btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $akun['id_akun']; ?>"><i class="fa-solid fa-trash"></i> Hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="POST">
          <div class="modal-body">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama akun" required>
                </div> 
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                </div> 
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                </div> 
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required minlength="6">
                </div>
                <div class="mb-3">
                    <label for="level" class="form-label">Level</label>
                    <select class="form-select" id="level" name="level" required>
                        <option value="">Pilih Level</option>
                        <option value="admin">Admin</option>
                        <option value="operator_barang">Operator Barang</option>
                        <option value="operator_mahasiswa">Operator Mahasiswa</option>
                    </select>
                </div>      
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
          </div>
      </form>
     </div>
  </div>
</div>

<?php foreach ($data_akun as $akun) : ?>
    <div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus akun <strong><?= $akun['nama']; ?></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?> 

<?php foreach ($data_akun as $akun) : ?>
    <div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fa-solid fa-user-pen me-2"></i>Ubah Data Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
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
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                        <div class="mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">Pilih Level</option>
                                <option value="admin" <?= $akun['level'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="operator_barang" <?= $akun['level'] == 'operator_barang' ? 'selected' : ''; ?>>Operator Barang</option>
                                <option value="operator_mahasiswa" <?= $akun['level'] == 'operator_mahasiswa' ? 'selected' : ''; ?>>Operator Mahasiswa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="ubah" class="btn btn-warning">Ubah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?> 

<?php include 'layout/footer.php'; ?>