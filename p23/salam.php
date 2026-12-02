<?php
$nama = $_GET["nama"] ?? "tamu";

echo "Halo, " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . "!";
?>
