<?php

// Memulai session
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Login Dulu!!');
            document.location.href='login.php';
          </script>";
    exit;
}

// Cek hak akses user
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
    echo "<script>
            alert('Perhatian Anda Tidak Punya Hak Akses!!');
            document.location.href='crud-modal.php';
          </script>";
    exit;
}

// Judul halaman
$title = 'Daftar Barang';

// Memanggil header
include 'layout/header.php';

// Mengambil data barang
$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");

?>
<div class="container mt-5">

    <!-- Judul Halaman -->
    <h1>
        <i class="fa-solid fa-boxes-stacked"></i> Data Barang
    </h1>

    <hr>

    <!-- Tombol Tambah -->
    <a href="tambah-barang.php" class="btn btn-primary mb-3">
        <i class="fa-solid fa-circle-plus"></i> Tambah
    </a>

    <!-- Tabel Data Barang -->
    <table class="table table-bordered table-striped mt-3" id="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Barcode</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($data_barang as $barang) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $barang['nama']; ?></td>
                    <td><?= $barang['jumlah']; ?></td>
                    <td>
                        Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?>
                    </td>
                    <!-- Barcode -->
                    <td class="text-center">
                        <img
                            src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>&print=true"
                            alt="Barcode">
                    </td>
                    <!-- Tanggal -->
                    <td>
                        <?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?>
                    </td>
                    <!-- Tombol Aksi -->
                    <td class="text-center" style="width:20%;">
                        <a
                            href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                            class="btn btn-success">
                            <i class="fa-regular fa-pen-to-square"></i> Ubah
                        </a>

                        <a
                            href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                            class="btn btn-danger"
                            onclick="return confirm('Yakin Data Barang Akan Dihapus?');">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
// Memanggil footer
include 'layout/footer.php';
?>