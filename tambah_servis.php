<?php
session_start();
include 'db.php';
$db = new Database();

if ($_SESSION['user']['role'] != 'teknisi') {
    die("Akses ditolak");
}

if (isset($_POST['simpan'])) {
    $db->insertServis($_POST['pelanggan'], $_POST['keluhan']);
    header("Location: servis.php");
}

$pelanggan = $db->getPelanggan();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>
</head>

<body>

    <div class="box">
        <h2>Tambah Servis</h2>

        <form method="POST">
            Pelanggan:
            <select name="pelanggan" required>
                <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                    <option value="<?= $p['id_pelanggan'] ?>">
                        <?= $p['nama'] ?>
                    </option>
                <?php } ?>
            </select>

            Keluhan:
            <input name="keluhan" required>

            <button name="simpan">Simpan</button>
        </form>

        <a href="servis.php">Kembali</a>
    </div>

</body>

</html>