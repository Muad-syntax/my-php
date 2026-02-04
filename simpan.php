<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama  = $_POST['nama'];
$umur   = $_POST['umur'];
$kelas  = $_POST['kelas'];
$alamat  = $_POST['alamat'];
$email  = $_POST['email'];

$query = "INSERT INTO tbuser VALUES ('$id', '$nama', '$umur', '$kelas', '$alamat', '$email')";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "Data siswa berhasil disimpan1 <br>"; 
    echo "<a href='index.php'>Kembali</a>"; 
} else {
    echo "Gagal menyiman data: " . mysqli_error($koneksi);
}
?>