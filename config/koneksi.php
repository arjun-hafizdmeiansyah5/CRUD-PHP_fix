<?php
// database.php

$db = mysqli_connect("localhost", "root", "", "crud_php");

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$koneksi = $db;
?>