<?php
require "auth.php";

require_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dasbor</title>
</head>
<body>

<h2>Selamat Datang!</h2>

<p>Halo, <?= e($_SESSION["user"]) ?></p>

<form method="post" action="logout.php">
    <input type="hidden" name="csrf_token"
           value="<?= e(csrf_token()) ?>">

    <button type="submit">Logout</button>
</form>

</body>
</html>
