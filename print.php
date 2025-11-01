<?php
require_once __DIR__ . '/vendor/autoload.php';
require 'functions.php';

$mahasiswa = query('SELECT * FROM mahasiswa');

$mpdf = new \Mpdf\Mpdf();
$html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="css/print.css">
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No. </th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Email</th>
        </tr>';
        $i = 1;
        foreach($mahasiswa as $data){
            $html .= '<tr>
            <td>'. $i++.'</td>
            <td><img src="img/'. $data["gambar"] .'" width="200"></td>
            <td>'. $data["nama"] .'</td>
            <td>'. $data["nim"] .'</td>
            <td>'. $data["jurusan"] .'</td>
            <td>'. $data["email"] .'</td>
            </tr>';
        }
    $html .= '</table>
</body>
</html>';
$mpdf->WriteHTML($html);
$mpdf->Output('daftar-mahasiswa.pdf', \Mpdf\Output\Destination::INLINE);
?>
