<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Batasi akses sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Batasi akses berdasarkan level user
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$title = 'Daftar Barang';

include 'layout/header.php'; // pastikan ini sudah include app.php dan database.php


?>


  <!-- /.content-wrapper -->

 
    
<div class="container mt-5">
 <h1> Tambah Data Barang</h1>
<hr>
<form action="tambah.php" method="POST">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Barang</label>
    <input type="text" class="form-control" id="nama" name="nama" required>
  </div>
  <div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah Barang</label>
    <input type="text" class="form-control" id="jumlah" name="jumlah" required>
  </div>
  <div class="mb-3">
    <label for="harga" class="form-label">Harga Barang</label>
    <input type="text" class="form-control" id="harga" name="harga" required>
  </div>
  <button type="submit" name="tambah" class="btn btn-primary">Submit</button>
</form>
</div>
              <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript">
  var ctx = document.getElementById("barchart").getContext("2d");

  var labels = <?= $labels_json ?>;
  var values = <?= $values_json ?>;

  // Generate warna otomatis sesuai jumlah data
  var baseColors = [
    '#29B0D0', '#2A516E', '#F07124', '#CBE0E3', '#979193', '#cccccc',
    '#e74c3c', '#2ecc71', '#9b59b6', '#f39c12', '#1abc9c', '#3498db'
  ];

  function getColors(count) {
    var bg = [], border = [];
    for (var i = 0; i < count; i++) {
      bg.push(baseColors[i % baseColors.length]);
      border.push(baseColors[i % baseColors.length]);
    }
    return { bg, border };
  }

  var colors = getColors(labels.length);

  var barChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: "Jumlah Barang",
        data: values,
        backgroundColor: colors.bg,
        borderColor: colors.border,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: true,
          position: 'top'
        }
      },
      scales: {
  y: {
    beginAtZero: true,
    suggestedMax: Math.max(40) + 10, 
    ticks: {
      precision: 0
    }
  },
  x: {
    ticks: {
      maxRotation: 45,
      minRotation: 0
    }
  }
}
    }
  });
</script>