<?php
session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

include 'config/app.php';

$id_barang = (int)$_GET['id_barang'];

// FIX: Panggil fungsi delete_barang, bukan delete_akun!
if (delete_barang($id_barang) > 0) {
    echo "<script>
        alert('Data barang berhasil dihapus!');
        document.location.href = 'index.php';
    </script>";
} else {
    echo "<script>
        alert('Data barang gagal dihapus!');
        document.location.href = 'index.php';
    </script>";
}
?>