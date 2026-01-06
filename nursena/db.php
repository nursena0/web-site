<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pasta_dunyasi"; // SQL'deki isimle aynı olmalı

// Hata raporlamayı açalım ki sorun varsa görelim
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Bağlantı koptu kral: " . $e->getMessage());
}
?>