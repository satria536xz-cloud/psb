<?php
session_start();

// Hapus semua session
$_SESSION = [];
session_destroy();
?>

<script>
    alert("Anda berhasil logout!");
    window.location.href = "index.php";
</script>