<?php

function select($query)
{
  global $db;
  $result = mysqli_query($db, $query);
  $rows = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
  }
  return $rows;

}

function create_barang($post)
{
  global $db;

  $nama = $post['nama'];
  $jumlah = $post['jumlah'];
  $harga = $post['harga'];
  $barcode = rand(100000, 999999); // Generate a random 10-digit barcode

  $query = "INSERT INTO barang VALUES ('', '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function update_barang($post)
{
  global $db;

  $id_barang = $post['id_barang'];
  $nama = $post['nama'];
  $jumlah = $post['jumlah'];
  $harga = $post['harga'];

  $query = "UPDATE barang SET nama='$nama', jumlah='$jumlah', harga='$harga' WHERE id_barang=$id_barang";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function delete_barang($id_barang)
{
  global $db;

  mysqli_query($db, "DELETE FROM barang WHERE id_barang = $id_barang");

  return mysqli_affected_rows($db);
}

function create_mahasiswa($post)
{
  global $db;

  $nama = $post['nama'];
  $prodi = $post['prodi'];
  $jk = $post['jk'];
  $telepon = $post['telepon'];
  $alamat = $post['alamat'];
  $email = $post['email'];
  $foto = upload_file();

  if (!$foto) {
    return false;
  }

  $query = "INSERT INTO mahasiswa VALUES ('', '$nama', '$prodi', '$jk', '$telepon','$alamat','$email', '$foto')";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function upload_file()
{
  $namaFile = $_FILES['foto']['name'];
  $ukuranFile = $_FILES['foto']['size'];
  $error = $_FILES['foto']['error'];
  $tmpName = $_FILES['foto']['tmp_name'];

  $ekstensiFileValid = ['jpg', 'jpeg', 'png'];
  $ekstensiFile = explode('.', $namaFile);
  $ekstensiFile = strtolower(end($ekstensiFile));


  if (!in_array($ekstensiFile, $ekstensiFileValid)) {
    echo "<script>
            alert('Format File Tidak Valid!');
            document.location.href = 'tambah-mahasiswa.php';
          </script>";
    return false;
  }

  // generate nama file baru
  $namaFileBaru = uniqid();
  $namaFileBaru .= '.';
  $namaFileBaru .= $ekstensiFile;

  move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);
return $namaFileBaru; 
}

function delete_mahasiswa($id_mahasiswa)
{
  global $db;

  $foto = select("SELECT foto FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
  unlink('assets/img/' . $foto['foto']);

  $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";
  mysqli_query($db, $query);
  return mysqli_affected_rows($db);
}

function update_mahasiswa($post)
{
  global $db;

  $id_mahasiswa = $post['id_mahasiswa'];
  $nama = $post['nama'];
  $prodi = $post['prodi'];
  $jk = $post['jk'];
  $telepon = $post['telepon'];
  $alamat = $post['alamat'];
  $email = $post['email'];
  $fotoLama = $post['foto_lama'];

  if ($_FILES['foto']['error'] === 4) {
    $foto = $fotoLama;
  } else {
    $foto = upload_file();
    if (!$foto) {
      return false;
    }
  }

  $query = "UPDATE mahasiswa SET nama='$nama', prodi='$prodi', jk='$jk', telepon='$telepon', email='$email', foto='$foto' WHERE id_mahasiswa=$id_mahasiswa";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
} 

function create_akun($post)
{
  global $db;

  $nama = $post['nama'];
  $username = $post['username'];
  $email = $post['email'];
  $password = $post['password'];
  $level = $post['level'];

  $password = password_hash($password, PASSWORD_DEFAULT);

  $query = "INSERT INTO akun (nama, username, email, password, level) VALUES ('$nama', '$username', '$email', '$password', '$level')";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

function hapus_akun($id_akun)
{
  global $db;

  mysqli_query($db, "DELETE FROM akun WHERE id_akun = $id_akun");

  return mysqli_affected_rows($db);
}

function update_akun($post)
{
  global $db;

  $id_akun = $post['id_akun'];
  $nama = $post['nama'];
  $username = $post['username'];
  $email = $post['email'];
  $password = $post['password'];
  $level = $post['level'];

  // Hash the password before updating
  $password = password_hash($password, PASSWORD_DEFAULT);

  $query = "UPDATE akun SET nama='$nama', username='$username', email='$email', password='$password', level='$level' WHERE id_akun=$id_akun";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}