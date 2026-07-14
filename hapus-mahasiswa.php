<?php

session_start();
// hapus.php
if (!isset($_SESSION['login'])) {
   echo "<script>
      alert('Anda harus login terlebih dahulu!');
      document.location.href = 'login.php';
    </script>";
    exit;
}
// 1. Memanggil file pusat kontrol aplikasi (database & controller)
include 'config/app.php';

// 2. Ambil ID mahasiswa yang dikirim lewat URL dari tombol delete di mahasiswa.php
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// 3. Jalankan fungsi delete_mahasiswa dengan mengirimkan ID-nya
if (delete_mahasiswa($id_mahasiswa) > 0) {
    // Jika berhasil dihapus, munculkan notifikasi sukses
    echo "<script>
        alert('Data mahasiswa berhasil dihapus!');
        document.location.href = 'mahasiswa.php';
    </script>";
} else {
    // Jika gagal, munculkan notifikasi gagal
    echo "<script>
        alert('Data mahasiswa gagal dihapus!');
        document.location.href = 'mahasiswa.php';
    </script>";
}
?>