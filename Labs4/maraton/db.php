<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=lab8_maraton;charset=utf8mb4",
    "root",
    ""
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>