<?php
session_start();
if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>
</head>

<body>
    <div class="box">
        <h2 align="center">Admin dasbord</h2>

        <a href="sparepart.php">Kelola Sparepart</a>
    </div>
</body>

</html>