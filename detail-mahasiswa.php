<?php
session_start();
include 'layout/header.php';
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu');
            document.location.href = 'login.php';
          </script>";
          exit;
}

$title = 'Detail Mahasiswa';

$id_mahasiswa = (int) $_GET['id_mahasiswa'];

$data_mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");
$mahasiswa = $data_mahasiswa[0];
?>

<div class="container mt-5">
 <h1> Data Mahasiswa </h1>
 <hr>
<table class="table table-bordered table-striped">
    <tr>
    <td>
        Nama
    </td>
    <td>: <?= $mahasiswa['nama'];?></td>
</tr>

<tr>
    <td>
        Program Studi
    </td>
    <td>: <?= $mahasiswa['prodi'];?></td>
</tr>
<tr>
    <td>
        Jenis Kelamin

    </td>
    <td>: <?= $mahasiswa['jk'];?></td>
</tr>

<tr>
    <td>
        Telepon
    </td>
    <td>: <?= $mahasiswa['telepon'];?></td>
</tr>

<tr>
    <td>
        Alamat
    </td>
    <td>
        :<?= $mahasiswa['alamat'];?>
    </td>
</tr>

<tr>
    <td>
        Email
    </td>
    <td>: <?= $mahasiswa['email'];?></td>
</tr>
<tr>
    <td width="50%">
        Foto
    </td>
    <td>: 
        <a href="assets/img/<?= $mahasiswa['foto']?>" target="_blank" rel="noopener noreferrer">
            <img src="assets/img/<?= $mahasiswa['foto'];?>" alt="foto" width=50%">
        </a>
    </td>
</tr>

  </table>

  <a href="mahasiswa.php" class="btn btn-secondary btn-sm" style="float: right ;">Kembali</a>
</div>


<?php include 'layout/footer.php'; ?>