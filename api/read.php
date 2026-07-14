<?php
// api/read.php

// 1. Panggil file konfigurasi utama
include '../config/app.php';

// 2. Set header biar browser/Postman tahu ini output JSON (API)
header("Content-Type: application/json");

// 3. Panggil fungsi select() bawaan controller lu (gak usah pusing mikirin $db atau $conn lagi!)
$barang = select("SELECT * FROM barang");

// 4. Ubah hasilnya ke JSON dan tampilkan
echo json_encode($barang);
?>