<?php

session_start();

if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}

// 1. Memanggil file pusat kontrol aplikasi (database & controller)
include 'config/app.php';

// 2. Ambil ID barang yang dikirim lewat URL dari tombol delete di index.php
$id_akun = (int)$_GET['id_akun'];

// 3. Jalankan fungsi delete_akun dengan mengirimkan ID-nya
if (delete_akun($id_akun) > 0) {
    // Jika berhasil dihapus, munculkan notifikasi sukses
    echo "<script>
        alert('Data akun berhasil dihapus!');
        document.location.href = 'crud-modal.php';
    </script>";
} else {
    // Jika gagal, munculkan notifikasi gagal
    echo "<script>
        alert('Data akun gagal dihapus!');
        document.location.href = 'crud-modal.php';
    </script>";
}
?>