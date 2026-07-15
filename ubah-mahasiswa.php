<?php

session_start();
 include 'layout/header.php';
if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data Berhasil Diubah');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Gagal Diubah');
                document.location.href = 'index.php';
              </script>";
    }
}

$id_mahasiswa = (int) $_GET['id_mahasiswa'];
$data_mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");
$mahasiswa = $data_mahasiswa[0];

?>

<div class="container mt-5">
 <h1> Ubah Data Mahasiswa</h1>
<hr>
<form action="ubah-mahasiswa.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa'] ?>">
<input type="hidden" name="foto_lama" value="<?= $mahasiswa['foto'] ?>">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Mahasiswa</label>
    <input type="text" class="form-control" id="nama" name="nama" value="<?= $mahasiswa['nama'] ?>" required>
  </div>
  <div class="row">
  <div class="mb-3 col-6">
    <label for="prodi" class="form-label">Program Studi</label>
    <select name="prodi" id="prodi" class="form-control" required>
      <option value="">-- Pilih Prodi --</option>
      <option value="Teknik Informatika" <?= $mahasiswa['prodi'] == 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
      <option value="Teknik Mesin" <?= $mahasiswa['prodi'] == 'Teknik Mesin' ? 'selected' : '' ?>>Teknik Mesin</option>
      <option value="Teknik Listrik" <?= $mahasiswa['prodi'] == 'Teknik Listrik' ? 'selected' : '' ?>>Teknik Listrik</option>
    </select>
  </div>
  <div class="mb-3 col-6">
    <label for="jk" class="form-label">Jenis Kelamin</label>
      <select name="jk" id="jk" class="form-control" required>
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki" <?= $mahasiswa['jk'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="Perempuan" <?= $mahasiswa['jk'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
      </select>
  </div>
</div>
  <div>
     <label for="telepon" class="form-label">Telepon</label>
      <input type="number" class="form-control" id="telepon" name="telepon" value="<?= $mahasiswa['telepon'] ?>" required> 
  </div>
  <div>
     <label for="alamat" class="form-label">Alamat</label>
     <textarea name="alamat" id="alamat"><?= $mahasiswa ['alamat'];?></textarea>
  </div>
   <div>
     <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" value="<?= $mahasiswa['email'] ?>" required>
  </div>
  <div>
     <label for="foto" class="form-label">Foto</label>
      <input type="file" class="form-control" id="foto" name="foto">
      onchange="previewImg()"
      <img src="" alt="" class="img-thumbnail mt-2" style="max-width: 200px">
      <p>
        <small> Gambar Sebelumnya</small>
        <img src="assets/img/<?= $mahasiswa['foto'] ?>" alt="foto" width="100px">
  </div>

  <button type="submit" name="ubah" class="btn btn-primary">Submit</button>
</form>
</div>

<script>
function previewImg() {
  const foto = document.querySelector('#foto');
  const imgPreview = document.querySelector('.img-thumbnail');

  const fileFoto = new FileReader();
  fileFoto.readAsDataURL(foto.files[0]);

  fileFoto.onload = function(e) {
    imgPreview.src = e.target.result;
  }
}
</script>

<?php include 'layout/footer.php'; ?>