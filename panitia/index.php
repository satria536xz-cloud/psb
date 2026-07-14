<?php
session_start();

if(!isset($_SESSION["login"])){
    header("location ../login.php");
}else if($_SESSION ['login'] && $_SESSION ['peran'] != 'panitia'){

    echo "<script>
            alert('LO GABOLEH MASUK');
            document.location.href = '../pelamar/index.php';
            </script>";
            }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Dashboard panitia</h1>
        <div>
    <div class="container">
        <div class="card">
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="verifikasi.php">Verifikasi</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
    </div>
    </div>
</div>
</body>
</html>