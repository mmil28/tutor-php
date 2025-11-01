<?php
// sleep(1);
require'../functions.php';

$keyword = $_GET["keyword"];

$query = "SELECT * FROM mahasiswa
            WHERE
            nama LIKE '%$keyword%' OR
            nim LIKE '%$keyword%' OR
            email LIKE '%$keyword%' OR
            jurusan LIKE '%$keyword%'
    ";
$mahasiswa = query($query);

?>
<link rel="stylesheet" href="css/index.css">
<div id="container"></div>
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