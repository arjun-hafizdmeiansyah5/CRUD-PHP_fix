<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title><?= $title; ?></title>
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="#">CRUD PHP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    
                    <?php if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'operator_barang') : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Data Barang</a>
                    </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'operator_mahasiswa') : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
                    </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['level'] == 'admin') : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="crud-modal.php">Kelola Akun</a>
                    </li>
                    <?php endif; ?>

                </ul>
            </div>

            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    Halo, <strong><?= $_SESSION['nama']; ?></strong> (<?= ucfirst($_SESSION['level']); ?>)
                </span>
                 <div class="nav-item">
                        <a href="logout.php" class="btn btn-danger" onclick="return confirm('Yakin ingin keluar?');">Keluar</a>  
                  </div>
            </div>

        </div>
    </nav>