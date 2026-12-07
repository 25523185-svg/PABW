<?php
require "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    http_response_code(403);
    exit("Akses ditolak!");
}

session_unset();
session_destroy();

header("Location: login.php");
exit;
