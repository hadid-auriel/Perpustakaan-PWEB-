<?php
require_once 'koneksi.php';
require_once 'auth.php';

$hasil = mysqli_query($koneksi,
    "SELECT * FROM anggota ORDER BY id ASC"
);
if (!$hasil) {
    die('Query error: ' . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>

        <input type="button" value="Logout" onclick="window.location.href='logout.php'">

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>No Anggota</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Hapus</th>
            <th>Edit</th>
        </tr>
    </thead>
    <body><a href="form_anggota.php">Kembali ke Data Anggota</a></body>
    <tbody>
        <?php $no = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['no_anggota'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['email'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['no_hp'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['jenis_anggota'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['alamat'] ?? ''); ?></td>
                <td>
                    <form action="hapus.php" method="post"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        <input type="hidden" name="id" value="<?= (int)($row['id'] ?? 0); ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
                <td>
                  <a href="edit.php?id=<?= (int)($row['id'] ?? 0); ?>">Edit</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>