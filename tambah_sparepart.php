<?php
session_start();
include 'db.php';
$db = new Database();

if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak");
}

if (isset($_POST['simpan'])) {
    $db->insertSparepart(
        $_POST['nama'],
        $_POST['stok'],
        $_POST['beli'],
        $_POST['jual']
    );
    header("Location: sparepart.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>

</head>

<body>

    <div class="box">
        <h2>Tambah Sparepart</h2>

        <form method="POST">
            Nama:
            <input name="nama" required>

            Stok:
            <input type="number" name="stok" required>

            Harga Beli:
            <input type="number" name="beli" required>

            Harga Jual:
            <input type="number" name="jual" required>

            <button name="simpan">Simpan</button>
        </form>

        <a href="sparepart.php">Kembali</a>
    </div>

</body>

</html>