<?php
session_start();
include 'db.php';
$db = new Database();

if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak");
}

$data = mysqli_fetch_assoc($db->laporanKeuangan());

$penjualan = $data['penjualan_sparepart'] ?? 0;
$jasa = $data['jasa_servis'] ?? 0;
$modal = $data['modal_sparepart'] ?? 0;

$laba = ($penjualan + $jasa) - $modal;


function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>

    
</head>

<body>

    <div class="container">

        <h2>Laporan Keuangan</h2>

        <table>
            <tr>
                <td>Total Penjualan Sparepart</td>
                <td><?= rupiah($penjualan) ?></td>
            </tr>
            <tr>
                <td>Total Jasa Servis</td>
                <td><?= rupiah($jasa) ?></td>
            </tr>
            <tr>
                <td>Modal Sparepart</td>
                <td><?= rupiah($modal) ?></td>
            </tr>

            <tr class="total">
                <td>Laba</td>
                <td><?= rupiah($laba) ?></td>
            </tr>
        </table>

        <br>
        <a href="dashboard_admin.php">Kembali</a>

    </div>

</body>

</html>