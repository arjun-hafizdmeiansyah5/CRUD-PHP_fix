<?php
session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Kirim Email';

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

<!-- Content Wrapper. Contains page content -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-envelope"></i> Kirim Email</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            <!-- ACTION DIARAHKAN KE email-proses.php -->
            <form action="email-proses.php" method="POST">
                
                <div class="form-group">
                    <label for="email_penerima" class="font-weight-bold">Email Penerima</label>
                    <input type="email" class="form-control" id="email_penerima" name="email_penerima" placeholder="Email Penerima" required>
                </div>

                <div class="form-group">
                    <label for="subject" class="font-weight-bold">Subject</label>
                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                </div>

                <div class="form-group">
                    <label for="pesan" class="font-weight-bold">Pesan</label>
                    <textarea class="form-control" id="pesan" name="pesan" rows="10" required></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" name="kirim" class="btn btn-primary px-4">Kirim</button>
                </div>

            </form>

        </div>
    </section>
</div>
<?php include 'layout/footer.php'; ?>