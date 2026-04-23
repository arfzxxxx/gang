<?php
session_start();
include 'db.php';
$db = new Database();

if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak");
}

$data = $db->getSparepart();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>
</head>

<body>

    <div class="container">

        <h2>Data Sparepart</h2>

        <a href="tambah_sparepart.php" class="btn">+ Tambah</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Aksi</th>
            </tr>

            <?php while ($d = mysqli_fetch_assoc($data)) {

                if ($d['stok'] == 0) {
                    $status = "Habis";
                } elseif ($d['stok'] < 3) {
                    $status = "Menipis";
                } else {
                    $status = "Aman";
                }

            ?>

                <tr>
                    <td><?= $d['id_sparepart'] ?></td>
                    <td><?= $d['nama'] ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td><?= $status ?></td>
                    <td><?= $d['harga_beli'] ?></td>
                    <td><?= $d['harga_jual'] ?></td>
                    <td>
                        <a href="edit_sparepart.php?id=<?= $d['id_sparepart'] ?>">Edit</a> |
                        <a href="hapus_sparepart.php?id=<?= $d['id_sparepart'] ?>">Hapus</a>
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>