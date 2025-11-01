<?php
/*
 * index.php - Halaman admin daftar mahasiswa
 *
 * Ringkasan kegunaan/komentar perubahan yang dibuat:
 * - File ini tetap menjalankan logika PHP asli: cek session, ambil data mahasiswa dari DB,
 *   menampilkan tabel, dan menangani pencarian.
 * - Penambahan presentasional (tidak mengubah logika):
 *   1) Link ke `css/index.css` ditambahkan di bagian <head> untuk styling presentasi.
 *   2) Dibuat blok HTML `.top-actions` yang menampung tombol Print (biru),
 *      tombol Tambah (ikon hijau, kelas `btn-add icon-only`), dan tombol Logout (merah).
 *      Tombol Tambah menggunakan inline SVG (ikon plus) dan hanya menampilkan ikon;
 *      atribut `title` dan `aria-label` tetap ada untuk aksesibilitas.
 *   3) Form pencarian dan judul dipusatkan lewat CSS; ada aturan cetak (@media print)
 *      yang menyembunyikan elemen interaktif saat mencetak.
 * - Semua perubahan bersifat presentasional/CSS/HTML; tidak ada perubahan terhadap
 *   pemrosesan data, query, atau kontrol akses.
 */
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}


require 'functions.php';

$mahasiswa = query('SELECT * FROM mahasiswa');

//tombol cari ditekan
if(isset($_POST["cari"])) {
    $mahasiswa = cari($_POST["keyword"]);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="css/index.css">
    <style>
        .loader{
            width: 100px;
            position: absolute;
            top: 118px;
            left: 230px;
            z-index: -1;
            display: none;
        }

        @media print{
            .logout{
                display: none;
            }

        }
    </style>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</head>
<body>
    <div class="top-actions">
        <a href="print.php" class="print-link" target="_blank">Print</a>
        <a href="tambah.php" class="btn-add" title="Tambah data mahasiswa" aria-label="Tambah data mahasiswa">
            <!-- plus icon (inline SVG) -->
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false" class="icon">
                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Tambah
        </a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
    <h1>Daftar Mahasiswa</h1>
    <br><br>


    <form action="" method="post">
        
    <input type="text" name="keyword" size="30" autofocus 
    placeholder="masukkan keyword pencarian..." autocomplete="off" id = "keyword">
    <button type="submit" name="cari" id="tombol-cari">Cari</button>

    <img src="img/loader.gif" class="loader">

    </form>


    <br>
    <div id="container">
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
        <tr>
            <th>No. </th>
            <th>Aksi</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Email</th>
        </tr>
        </thead>
        <tbody id="table-body">
        <?php $i = 1; ?>
<?php foreach ($mahasiswa as $data) :?>
        <tr>
            <td><?= $i; ?></td>
            <td>
                <!-- Action buttons: edit (pencil) and delete (trash) as icon-only links -->
                <a href="ubah.php?id=<?= $data["id"]; ?>" class="action-btn action-edit" title="Ubah" aria-label="Ubah <?= htmlspecialchars($data['nama']); ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <path d="M3 21v-3.75L14.06 6.19l3.75 3.75L6.75 21H3zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" stroke="currentColor" stroke-width="0" fill="currentColor"/>
                    </svg>
                </a>
                <a href="hapus.php?id=<?= $data["id"]; ?>" class="action-btn action-delete" onclick="return confirm('Yakin ingin menghapus?');" title="Hapus" aria-label="Hapus <?= htmlspecialchars($data['nama']); ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <path d="M3 6h18M8 6v14a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6M10 6V4a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </td>
            <td><img src="img/<?= $data["gambar"]; ?>" width="200" alt=""></td>
            <td><?= $data["nama"]; ?></td>
            <td><?= $data["nim"]; ?></td>
            <td><?= $data["jurusan"]; ?></td>
            <td><?= $data["email"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    
</body>
</html>