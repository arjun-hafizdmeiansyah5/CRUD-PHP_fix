<?php
// Load library PHPMailer (sesuaikan path/jalur foldernya dengan yang ada di project/modul lu)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'assets/PHPMailer/src/Exception.php';
require 'assets/PHPMailer/src/PHPMailer.php';
require 'assets/PHPMailer/src/SMTP.php';

if (isset($_POST['kirim'])) {
    // Ambil data dari form email.php
    $email_penerima = $_POST['email_penerima'];
    $subject        = $_POST['subject'];
    $pesan          = $_POST['pesan'];

    $mail = new PHPMailer(true);

    try {
        // --- KONFIGURASI SMTP SERVER ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';                 // Server SMTP Gmail
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hafidzmeyansah@gmail.com';     // ⚠️ GANTI: Pake Email Gmail Lu
        $mail->Password   = 'duwdgznaihoirexz';             // ⚠️ GANTI: Pake "App Password" dari Google Akun lu (Bukan password email utama)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // --- PENGIRIM & PENERIMA ---
        $mail->setFrom('hafidzmeyansah@gmail.com', 'CRUD PHP Mubatekno'); // Email pengirim
        $mail->addAddress($email_penerima);                                // Email tujuan

        // --- KONTEN EMAIL ---
        $mail->isHTML(true);                                  // Set email pakai format HTML
        $mail->Subject = $subject;
        $mail->Body    = nl2br($pesan);                       // nl2br biar enter/baris baru di textarea terbaca di email

        // Eksekusi kirim
        $mail->send();
        
        // Alihkan kembali ke halaman email sambil ngasih alert sukses
        echo "<script>
                alert('Email berhasil dikirim!');
                window.location.href='email.php';
              </script>";

    } catch (Exception $e) {
        // Jika gagal
        echo "<script>
                alert('Email gagal dikirim. Error: {$mail->ErrorInfo}');
                window.location.href='email.php';
              </script>";
    }
} else {
    // Kalau coba akses file ini langsung tanpa pencet tombol kirim, balikin ke form
    header("Location: email.php");
    exit;
}