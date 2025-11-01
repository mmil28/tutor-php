<?php
/*
 * tambah.php - Form tambah data mahasiswa
 *
 * Penjelasan:
 * - File ini memerlukan user yang sudah login (cek session) sebelum menampilkan form.
 * - Form menggunakan enctype="multipart/form-data" karena ada upload gambar.
 * - Fungsi `tambah()` di `functions.php` melakukan validasi, upload gambar, dan insert DB.
 * - Saya menambahkan link ke `css/tambah.css` agar form terlihat rapi; tidak ada perubahan logika.
 */
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}
require 'functions.php';

//cek apakah tombol submit sudah ditekan atau belum
if(isset($_POST["submit"]) ){
    //cek apakah data berhasil ditambahkan atau tidak
    if(tambah($_POST) > 0 ){
        echo "<script>
        alert('data berhasil ditambahkan');
        document.location.href = 'index.php';
        </script>";
    }
    else{
        echo "<script>
        alert('data gagal ditambahkan');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah data mahasiswa</title>
    <link rel="stylesheet" href="css/tambah.css">
</head>
<body>
    <h1>Tambah data mahasiswa</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="nim">NIM: </label>
                <input type="text" name="nim" id="nim"
                required>
            </li>
            <li>
                <label for="nama">Nama: </label>
                <input type="text" name="nama" id="nama">
            </li>
            <li>
                <label for="jurusan">Jurusan: </label>
                <input type="text" name="jurusan" id="jurusan">
            </li>
            <li>
                <label for="email">Email: </label>
                <input type="text" name="email" id="email">
            </li>
            <li>
                <label for="gambar">Gambar: </label>
                <input type="file" name="gambar" id="gambar">
            </li>
            <li>
                <button type="submit" name="submit">Tambah Data!</button>
            </li>
        </ul>
    </form>
</body>
</html>