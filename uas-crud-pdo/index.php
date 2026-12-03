<?php
// SOAL 2 - Read: menampilkan data buku
require 'koneksi.php';

// TODO 3: ambil semua data dari tabel buku, urutkan berdasarkan id terbaru
$stmt = ........................................;
$data = $stmt->........................(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
</head>

<body>
    <h2>Data Buku</h2>
    <a href="tambah.php">+ Tambah Buku</a>
    <table border="1" cellpadding="6">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <!-- TODO 4: tampilkan data dengan perulangan (buka perulangan di sini) -->
        <?php ........................ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td>........................</td>
            <td>........................</td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <!-- TODO 4 (lanjutan): tutup perulangan di sini -->
        <?php ........................ ?>
    </table>
</body>

</html>