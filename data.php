<?php
require_once ('koneksi.php');

$hasil = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>

    <table border = '1'>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1;?>
        <?php while($row = mysqli_fetch_assoc($hasil)){?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['prodi']); ?></td>
            <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
            <td><?= htmlspecialchars($row['alamat']); ?></td>
        </tr>
        <?php }; ?>
    </tbody>
    </table>
</body>
</html>