<?php
include 'koneksi.php';
$query = "SELECT * FROM tbuser";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>
    <h2>Data User</h2>
    <table border="1" cellpadding="8" cellspacing="0" class="table">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>Email</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)){?>
        <tr>
            <td><?php echo $row['id_user']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['umur']; ?></td>
            <td><?php echo $row['kelas']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>