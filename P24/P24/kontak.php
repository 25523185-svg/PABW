<?php
require "helpers.php";

$nama = "";
$email = "";
$pesan = "";
$errorNama = "";
$errorEmail = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "") {
        $errorNama = "Nama tidak boleh kosong.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorEmail = "Email tidak valid.";
    }

    if ($errorNama === "" && $errorEmail === "") {
        $sukses = "Pesan berhasil dikirim!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak</title>
</head>
<body>

<h2>Form Kontak</h2>

<form method="post">
    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?= e($nama) ?>">
    <span style="color:red"><?= e($errorNama) ?></span>
    <br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?= e($email) ?>">
    <span style="color:red"><?= e($errorEmail) ?></span>
    <br><br>

    <label>Pesan:</label><br>
    <textarea name="pesan"><?= e($pesan) ?></textarea>
    <br><br>

    <button type="submit">Kirim</button>
</form>

<?php if ($sukses !== ""): ?>
    <p><?= e($sukses) ?></p>
    <p>Nama: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
    <p>Pesan: <?= e($pesan) ?></p>
<?php endif; ?>

</body>
</html>
