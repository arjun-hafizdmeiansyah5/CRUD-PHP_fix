<?php
// login.php
session_start();

include 'config/app.php';

if (isset($_POST['login'])) {
    
$username = mysqli_real_escape_string($db, $_POST['username']);
$password = $_POST['password']; // Langsung ambil murni dari input form
    // Check apakah username ada di database
    $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

    // Pastikan data ditemukan terlebih dahulu!
    if (mysqli_num_rows($result) === 1) {
        // Gw ganti jadi $row biar sinkron sama kodingan lu ke bawah
        $row = mysqli_fetch_assoc($result);

        // Pengecekan password murni pake variabel $row yang udah aman
        // Di dalam file login.php lu, cari dan sesuaikan bagian ini:
        if (password_verify($password, $row['password'])) {
            // 1. Set semua session data user yang login
            $_SESSION['login']    = true;
            $_SESSION['id_akun']  = $row['id_akun'];
            $_SESSION['nama']     = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email']    = $row['email'];
            $_SESSION['level']    = $row['level']; // Mengambil level asli dari DB

            // 2. LOGIKA REDIRECT PINTAR SESUAI ROLE MASING-MASING:
            if ($_SESSION['level'] == 'operator_mahasiswa') {
                // Operator Mahasiswa otomatis langsung ke halaman mahasiswa
                header("Location: mahasiswa.php");
            } else if ($_SESSION['level'] == 'operator_barang') {
                // Operator Barang otomatis langsung ke halaman barang (index)
                header("Location: index.php");
            } else if ($_SESSION['level'] == 'admin') {
                // Admin bebas, kita default-kan masuk ke halaman barang (index) dulu
                header("Location: index.php");
            } else {
                // Jika ada level lain yang gak dikenal, tendang ke login lagi biar gak ngebug
                header("Location: login.php");
            }
            exit;
        }
    }
    
    // Kalau username gak ada ATAU password salah, set error jadi true
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CRUD PHP</title>
    <meta name="description" content="">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <link rel="stylesheet" href="assets/css/signin.css">
</head>
<body>

<main class="form-signin w-100 m-auto text-center">
    <form action="" method="POST">
        <img class="mb-4" src="assets/img/logoB.svg" alt="Logo" width="72" height="57">
        
        <h1 class="h3 mb-3 fw-bold text-dark">Admin Login</h1>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger text-start py-2" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> Username/Password salah!
            </div>
        <?php endif; ?>

        <div class="form-floating">
            <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autocomplete="off">
            <label for="username"><i class="fa-solid fa-user text-muted me-2"></i>Username</label>
        </div>
        
        <div class="form-floating">
<!-- Matikan autofill dengan menambahkan autocomplete="new-password" dan hapus tulisan value jika ada -->
            <input type="password" name="password" class="form-control" id="password" placeholder="Password" autocomplete="new-password" required>
            <label for="password"><i class="fa-solid fa-lock text-muted me-2"></i>Password</label>
        </div>

        <div class="form-check text-start mb-3">
            <input class="form-check-input" type="checkbox" value="" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>

        <button class="w-100 btn btn-lg btn-primary fw-medium" type="submit" name="login">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>

        <p class="mt-4 mb-3 text-muted text-center">&copy; 2026 CRUD PHP</p>
    </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>
</body>
</html>