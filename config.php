<?php
$pdo = new PDO("mysql:host=localhost;dbname=church_db;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function displayBlob($blob, $default = 'https://via.placeholder.com/800x600') {
    if (!$blob) return $default;
    return 'data:image/jpeg;base64,' . base64_encode($blob);
}
?>