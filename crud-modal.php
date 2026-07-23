<?php
session_start();

// 1. Cek login & hak akses
if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
   exit;
}

if ($_SESSION["level"] !== '1') {
   echo "<script>
      alert('Akses ditolak! Halaman ini hanya untuk Admin.');
      document.location.href = 'index.php';
   </script>";
   exit;
}

// 2. Load Config & Header
include 'config/app.php';
$title = 'Daftar Akun';
include 'layout/header.php';

// Ambil data dari database
$data_akun = select("SELECT * FROM akun"); 

// Ambil nama file halaman ini secara dinamis biar lemparannya gak salah alamat
$nama_file_ini = basename($_SERVER['PHP_SELF']);

// --- PROSES TAMBAH AKUN ---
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

// --- PROSES UBAH AKUN ---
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

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Akun</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Data Akun</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    
                    <div class="card" style="border-top: 3px solid #007bff;">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-user-cog"></i> Tabel Data Akun</h3>
                        </div>
                        
                        <div class="card-body">
                            <!-- Tombol Tambah (Bootstrap 4 format) -->
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambah">
                                <i class="fas fa-plus"></i> Tambah
                            </button>

                            <!-- Tabel memakai ID #tabel-akun agar otomatis diatur oleh script footer lu -->
                            <table id="tabel-akun" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center" width="5%">No</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Username</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Password</th>
                                        <th scope="col" class="text-center" width="20%">Aksi</th>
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
                                            <td><em class="text-muted">Password ter-enkripsi</em></td>        
                                            <td class="text-center">
                                                <!-- Tombol Ubah (Bootstrap 4 format) -->
                                                <button type="button" class="btn btn-success btn-sm mr-1" data-toggle="modal" data-target="#modalUbah<?= $akun['id_akun']; ?>">
                                                    <i class="fas fa-edit"></i> Ubah
                                                </button>
                                                <!-- Tombol Hapus (Bootstrap 4 format) -->
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalHapus<?= $akun['id_akun']; ?>">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<!-- ==================== MODAL TAMBAH ==================== -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Akun</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" method="POST">
          <div class="modal-body">
                <div class="form-group mb-3">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="nama" placeholder="Nama akun" required autocomplete="off">
                </div> 
                <div class="form-group mb-3">
                    <label>Username</label>
                    <input type="text" class="form-control" name="username" placeholder="Username" required autocomplete="off">
                </div> 
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div> 
                <div class="form-group mb-3">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Password" required minlength="5">
                </div>
                <div class="form-group mb-3">
                    <label>Level</label>
                    <select class="form-control custom-select" name="level" required>
                        <option value="">Pilih Level</option>
                        <option value="admin">Admin</option>
                        <option value="operator_barang">Operator Barang</option>
                        <option value="operator_mahasiswa">Operator Mahasiswa</option>
                    </select>
                </div>      
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
          </div>
      </form>
     </div>
  </div>
</div>

<!-- ==================== MODAL UBAH ==================== -->
<?php foreach ($data_akun as $akun) : ?>
    <div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Ubah Data Akun</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">
                        
                        <div class="form-group mb-3">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" value="<?= $akun['nama']; ?>" required>
                        </div> 
                        <div class="form-group mb-3">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" value="<?= $akun['username']; ?>" required>
                        </div> 
                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" value="<?= $akun['email']; ?>" required>
                        </div> 
                        <div class="form-group mb-3">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                         <div class="form-group mb-3">
                            <label>Level</label>
                            <select class="form-control custom-select" name="level" required>
                                <option value="1" <?= $akun['level'] == '1' ? 'selected' : ''; ?>>Admin</option>
                                <option value="2" <?= $akun['level'] == '2' ? 'selected' : ''; ?>>Operator Barang</option>
                                <option value="3" <?= $akun['level'] == '3' ? 'selected' : ''; ?>>Operator Mahasiswa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" name="ubah" class="btn btn-success">Ubah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?> 

<!-- ==================== MODAL HAPUS ==================== -->
<?php foreach ($data_akun as $akun) : ?>
    <div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus akun <strong><?= $akun['nama']; ?></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>&page=<?= $nama_file_ini; ?>" class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?> 

<?php include 'layout/footer.php'; ?>