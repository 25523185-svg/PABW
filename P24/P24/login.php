<?php
require "auth.php";
require "users.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!csrf_valid()) {
        http_response_code(403);
        exit("Token CSRF tidak valid!");
    }

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if (isset($users[$username]) &&
        password_verify($password, $users[$username])) {

        session_regenerate_id(true);
        $_SESSION["user"] = $username;

        header("Location: dasbor.php");
        exit;

    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<p style="color:red"><?= e($error) ?></p>

<form method="post">
    <input type="hidden" name="csrf_token"
           value="<?= e(csrf_token()) ?>">

    Username:<br>
    <input type="text" name="username">
    <br><br>

    Password:<br>
    <input type="password" name="password">
    <br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
