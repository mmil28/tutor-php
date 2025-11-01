<?php
/*
 * registrasi.php - Halaman pendaftaran user baru
 *
 * Keterangan:
 * - Form registrasi memanggil fungsi `registrasi()` di `functions.php` untuk
 *   memvalidasi, hash password, dan menyimpan user baru ke DB.
 * - Saya menambahkan link ke `css/registrasi.css` agar form tampil lebih rapi.
 * - Komentar ini hanya menjelaskan tujuan presentasi; logika tetap tidak diubah.
 */
require 'functions.php';

if( isset($_POST["register"]) ) {
    if(registrasi($_POST) > 0){
        // jika fungsi registrasi berhasil (mengembalikan > 0), beri tahu user dan
        // alihkan ke halaman login supaya user bisa langsung login dengan akun baru.
        echo "<script>
            alert('user baru berhasil ditambahkan!');
            document.location.href = 'login.php';
            </script>"; // redirect ke login.php setelah alert
    } else{
        echo mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
    <link rel="stylesheet" href="css/registrasi.css">
    <style>
        label{
            display: block;
        }
    </style>
</head>
<body>
    <h1>Halaman Registrasi</h1>

    <form action="" method="post">
        <ul>
            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username">
            </li>
            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password">
            </li>
            <li>
                <label for="password2">Konfirmasi Password :</label>
                <input type="password" name="password2" id="password2">
            </li>
            <li>
                <button type="submit" name="register">Register</button>
            </li>
        </ul>
    </form>
    <!--
        Link ke halaman login: ini adalah cara sederhana untuk "menghubungkan" halaman registrasi
        dengan halaman login sehingga user yang baru mendaftar bisa langsung menuju halaman login.
        Menggunakan <a href="login.php"> sesuai pola penulisan link di proyek ini.
    -->
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>