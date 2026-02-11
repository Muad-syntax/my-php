<?php
include "tampil.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Muad</title>
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>
    <h2>From Input Data Muad</h2>
    <form action="simpan.php" method="post">
        <label>id</label>
        <input type="text" name="id_user" require>
        
        <label>nama</label>
        <input type="text" name="nama" require>

        <label>Umur</label>
        <input type="text" name="umur" require>
        
        <label>Kelas</label>
        <input type="text" name="kelas" require>
        
        <label>Alamat</label>
        <input type="text" name="alamat" require>
        
        <label>Email</label>
        <input type="email" name="email" require>

        <button type="sumbit">Simpan</button>
    </form>
</body>
</html>