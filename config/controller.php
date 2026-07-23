<?php
// config/controller.php

// 1. Fungsi menampilkan data
function select($query) 
{
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

// 2. Fungsi CRUD Barang
function create_barang($post) {
    global $db;
    $nama   = htmlspecialchars($post['nama']);
    $jumlah = htmlspecialchars($post['jumlah']); 
    $harga  = htmlspecialchars($post['harga']);  
    $barcode   = rand(100000, 999999);

    $query = "INSERT INTO barang (nama, jumlah, harga, barcode, tanggal) 
              VALUES ('$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function update_barang($post)
{
    global $db;
    $id_barang = htmlspecialchars($post['id_barang']);
    $nama      = htmlspecialchars($post['nama']);
    $jumlah    = htmlspecialchars($post['jumlah']);
    $harga     = htmlspecialchars($post['harga']);

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function delete_barang($id_barang)
{
    global $db;
    $query = "DELETE FROM barang WHERE id_barang = $id_barang";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

// 3. Fungsi Upload & CRUD Mahasiswa
function upload_foto()
{
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    if ($error === 4) {
        return false; 
    }

    $ekstensiFotoValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFoto      = explode('.', $namaFile);
    $ekstensiFoto      = strtolower(end($ekstensiFoto));

    if (!in_array($ekstensiFoto, $ekstensiFotoValid)) {
        echo "<script>alert('Yang kamu upload bukan foto (.jpg/.jpeg/.png) jir!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran foto terlalu besar, maksimal 2 MB!');</script>";
        return false;
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiFoto;
    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function create_mahasiswa($post)
{
    global $db;
    $nama    = htmlspecialchars($post['nama']);
    $prodi   = htmlspecialchars($post['prodi']);
    $jk      = htmlspecialchars($post['jk']);
    $telepon = htmlspecialchars($post['telepon']);
    $alamat  = stripslashes($post['alamat']);
    $email   = htmlspecialchars($post['email']);
    
    $foto = upload_foto();

    if (!$foto) {
        echo "<script>alert('Pilih foto terlebih dahulu untuk mahasiswa baru jir!');</script>";
        return false;
    }

    $query = "INSERT INTO mahasiswa (nama, prodi, jk, telepon, alamat, email, foto) 
              VALUES ('$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function update_mahasiswa($post)
{
    global $db;
    $id_mahasiswa = (int)$post['id_mahasiswa'];
    $nama         = htmlspecialchars($post['nama']);
    $prodi        = htmlspecialchars($post['prodi']);
    $jk           = htmlspecialchars($post['jk']);
    $telepon      = htmlspecialchars($post['telepon']);
    $alamat       = stripslashes($post['alamat']);
    $email        = htmlspecialchars($post['email']);
    $fotoLama     = htmlspecialchars($post['fotoLama']);

    if ($_FILES['foto']['error'] === 4) {
        $foto = $fotoLama; 
    } else {
        $foto = upload_foto();
        if (!$foto) {
            return false;
        }
        if ($fotoLama != 'foto.jpg' && file_exists('assets/img/' . $fotoLama)) {
            unlink('assets/img/' . $fotoLama);
        }
    }

    $query = "UPDATE mahasiswa SET 
                nama = '$nama', 
                prodi = '$prodi', 
                jk = '$jk', 
                telepon = '$telepon',
                alamat = '$alamat', 
                email = '$email', 
                foto = '$foto' 
              WHERE id_mahasiswa = $id_mahasiswa";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function delete_mahasiswa($id_mahasiswa)
{
    global $db;
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

// 4. Fungsi CRUD Akun
function create_akun($post) {
    global $db;
    $nama     = htmlspecialchars($post['nama']);
    $username = htmlspecialchars($post['username']);
    $email    = htmlspecialchars($post['email']);
    $password = htmlspecialchars($post['password']);
    $level    = htmlspecialchars($post['level']);

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO akun (nama, username, email, password, level) 
              VALUES ('$nama', '$username', '$email', '$password', '$level')";
              
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function update_akun($post)
{
    global $db;
    $id_akun  = (int)$post['id_akun'];
    $nama     = htmlspecialchars($post['nama']);
    $username = htmlspecialchars($post['username']);
    $email    = htmlspecialchars($post['email']);
    $level    = htmlspecialchars($post['level']);
    $password = htmlspecialchars($post['password']); 

    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";
    } else {
        $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', level = '$level' WHERE id_akun = $id_akun";
    }

    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

function delete_akun($id_akun)
{
    global $db;
    $query = "DELETE FROM akun WHERE id_akun = $id_akun";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

