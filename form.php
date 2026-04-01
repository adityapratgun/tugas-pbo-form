<?php
if (isset($_GET['pesan']) && $_GET['pesan']=="gagal") {
    echo "<p style='color:red;'>Login gagal, silakan cek username dan password lalu coba lagi.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form action="cekLogin.php" method="post" id="input">
        <label for="name">Nama: </label>
        <input type="text" name="name" id="name" required><br><br>
        <label for="email">Email: </label>
        <input type="email" name="email" id="email"><br><br>
        <label for="username">username: </label>
        <input type="text" name="username" id="username"><br><br>
        <label for="password">Password: </label>
        <input type="password" name="password" id="password" required><br><br>
        <input type="submit" name="Login" value="Login">
    </form>
</body>
</html>