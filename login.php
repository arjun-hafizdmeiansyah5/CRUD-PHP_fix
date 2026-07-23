<?php

session_start();
//password sementara
//echo password_hash("admin", PASSWORD_DEFAULT); die(); 

include 'config/app.php';

// Cek apakah tombol login ditekan
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // secret key
    $secret_key = "6Ld4O1wtAAAAAETrshMzfBbEicZ0Lsqp1f9iLsKk";

    $verifikasi = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secret_key . '&response=' . $_POST['g-recaptcha-response']);
    $response = json_decode($verifikasi);

    // ⚡ FIX 1: Cek dulu apakah Google memvalidasi reCAPTCHA dengan sukses
    if ($response->success) {
        
        // Cek username ke database jika reCAPTCHA sukses
        $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

        // Jika ada user
        if (mysqli_num_rows($result) == 1) {
            // Check passwordnya
            $hasil = mysqli_fetch_assoc($result);

            // Set session jika password benar
            if (password_verify($password, $hasil['password'])) {
                $_SESSION['login']      = true;
                $_SESSION['id_akun']    = $hasil['id_akun'];
                $_SESSION['nama']       = $hasil['nama'];
                $_SESSION['username']   = $hasil['username'];
                $_SESSION['email']      = $hasil['email'];
                $_SESSION['level']      = $hasil['level'];

                // Jika sudah benar arahkan ke index.php
                header("Location: index.php");
                exit;
            }
        }
        // Jika username gak ada ATAU password salah
        $error = true;

    } else {
        // ⚡ FIX 2: Jika reCAPTCHA gagal/tidak dicentang saat form disubmit
        $errorRecaptcha = true;
    }
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · CRUD PHP</title>

    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- CSS Inline Sakti biar Layout Auto ke Tengah & Gak Kejepit di Kiri -->
    <style>
      html, body {
        height: 100%;
      }
      body {
        display: flex;
        align-items: center;
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: #f5f5f5;
      }
      .form-signin {
        width: 100%;
        max-width: 330px;
        padding: 15px;
        margin: auto;
      }
      .form-signin .form-floating:focus-within {
        z-index: 2;
      }
      .form-signin input[type="text"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
      }
      .form-signin input[type="password"] {
        margin-bottom: 15px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
      }
    </style>
  </head>
  <body class="text-center">
    
    <main class="form-signin">
      <!-- ACTION DIKOSONGKAN agar memproses ke file ini sendiri, bebas dari eror 404 -->
      <form action="" method="POST">
        
        <!-- Logo Bootstrap -->
        <img class="mb-4" src="https://getbootstrap.com/docs/5.0/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57">
        <h1 class="h3 mb-3 fw-normal">Admin Login</h1>

        <!-- Notifikasi jika username/password salah -->
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger py-2">
                <small><b>Username atau Password salah!</b></small>
            </div>
        <?php endif; ?>

        <!-- ⚡ FIX 3: Notifikasi jika reCAPTCHA belum dicentang -->
        <?php if (isset($errorRecaptcha)) : ?>
            <div class="alert alert-warning py-2">
                <small><b>Silakan centang reCAPTCHA terlebih dahulu!</b></small>
            </div>
        <?php endif; ?>

        <!-- Input Username -->
        <div class="form-floating">
          <input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username" required autocomplete="off">
          <label for="floatingInput">Username</label>
        </div>
        
        <!-- Input Password -->
        <div class="form-floating">
          <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
          <label for="floatingPassword">Password</label>
        </div>

        <!-- Google reCAPTCHA Box -->
        <div class="mb-3">
            <div class="g-recaptcha" data-sitekey="6Ld4O1wtAAAAACTLhG7RLV-XTye8aK0SaMecEEVd"></div>
        </div>

        <!-- Tombol Login -->
        <button class="w-100 btn btn-lg btn-primary" type="submit" name="login">Login</button>
        <p class="mt-5 mb-3 text-muted">&copy; 2017–2026</p>
      </form>
    </main>

    <!-- ⚡ SCRIPT PENILAIAN & RECAPTCHA -->
    <script src="assets-template/plugins/jquery/jquery.min.js"></script>
    <script src="assets-template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- API Script Google reCAPTCHA biar widget centang robotnya muncul -->
    <script src="https://www.google.com/recaptcha/api.js"></script>
  </body>
</html>