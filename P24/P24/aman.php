<?php
require "helpers.php";

$q = $_GET["q"] ?? "";
$pw = $_GET["pw"] ?? "";

echo "<p>Hasil pencarian: " . e($q) . "</p>";

$hash = password_hash($pw, PASSWORD_DEFAULT);

echo "<p>Hash kata sandi: " . e($hash) . "</p>";

echo "<p>Password Verify: ";
var_dump(password_verify($pw, $hash));
echo "</p>";
