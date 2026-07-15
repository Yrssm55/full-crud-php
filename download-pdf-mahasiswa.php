<?php

session_start();


if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu');
            document.location.href = 'login.php';
          </script>";
          exit;
}


if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
            alert('Anda Tak Punya Hak Akses');
            document.location.href = 'crud-modal.php';
          </script>";
          exit;
}

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

$data_barang = select("SELECT * FROM mahasiswa");

  $content = '';
$content .= '<style type="text/css"> 
    .gambar {
    width: 50px;
     }
    </style>';
$content .= '
<page>
<table border="1" align="center">

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Foto</th>
        </tr>';

        $no = 1;
        foreach ($data_barang as $row) {
            $content .='

        <tr>
                <td>' . $no++ . '</td>
                <td>' . $row['nama'] . '</td>
                <td>' . $row['prodi'] . '</td>
                <td>' . $row['jk'] . '</td>
                <td>' . $row['telepon'] . '</td>
                <td>' . $row['email'] . '</td>
               <td><img src="' . __DIR__ . '/assets/img/' . $row['foto'] . '" class="gambar"></td>
        </tr>
        ';
        }

$content .= '</table>
</page>';

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
ob_start();
$html2pdf->output('Laporan-mahasiswa.pdf');