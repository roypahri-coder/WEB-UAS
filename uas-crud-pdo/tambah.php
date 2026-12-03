<?php
// SOAL 3 - Create: menambah data buku
require 'koneksi.php';

$error = "";

if (isset($_POST['simpan'])) {
    $judul   = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $tahun   = $_POST['tahun'];

    // TODO 5: validasi, jika ada field kosong tampilkan pesan error
    if (........................................) {
        $error = "Semua field wajib diisi!";
    } else {
        // TODO 6: INSERT memakai prepared statement + named placeholder
        $sql  = "........................................";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([........................................]);

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>

<body>
    <h2>Tambah Buku</h2>
    <?php if ($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="judul" placeholder="Judul"><br><br>
        <!-- TODO 7: lengkapi input penulis (text) dan tahun (number) -->
        ........................................
        <br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>

</html>