<?php
session_start();
include 'db.php';
$db = new Database();

if ($_SESSION['user']['role'] != 'teknisi') {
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

        <h2>Stok Sparepart</h2>

        <table>
            <tr>
                <th>Nama</th>
                <th>Stok</th>
                <th>Status</th>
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
                    <td><?= $d['nama'] ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td><?= $status ?></td>
                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>