<?php
// SOAL 4 - Update: mengubah data buku
require 'koneksi.php';

$id = $_GET['id'];

// TODO 8: ambil satu data buku berdasarkan id (prepared statement)
$stmt = $pdo->prepare("........................................");
$stmt->execute([........................................]);
$buku = $stmt->........................(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {
    // TODO 9: UPDATE judul, penulis, tahun berdasarkan id
    $sql  = "........................................";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([........................................]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>

<body>
    <h2>Edit Buku</h2>
    <form method="post">
        <!-- TODO 10: isi value setiap input dengan data lama ($buku) -->
        <input type="text" name="judul" value="........................"><br><br>
        <input type="text" name="penulis" value="........................"><br><br>
        <input type="number" name="tahun" value="........................"><br><br>
        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</body>

</html>