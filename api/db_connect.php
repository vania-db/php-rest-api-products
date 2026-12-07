<?php
$pdo = new PDO(
'mysql:host=localhost;port=3306;dbname=stock;charset=utf8mb4',
'api_stock',
'StockTD2026!',
[
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false
]
);
