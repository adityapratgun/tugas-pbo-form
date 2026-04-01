<?php
session_start();

//You can't access this page with just typing profil.php lol
if (!isset($_SESSION['nama'])) {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <h3>Anda telah berhasil login</h3>
    <p>Nama: <?php echo $_SESSION['nama']; ?></p>
    <p> Email: <?php echo $_SESSION['email']; ?> </p>
    <a href="logout.php">Logout</a>
</body>
</html>