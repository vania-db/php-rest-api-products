<?php

function respond(int $status, ?array $data = null): void
{
http_response_code($status);
if ($data !== null) {
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_UNESCAPED_UNICODE);
}
exit;
}
respond(200, ['message' => 'API operationnelle']);

function getProducts(PDO $pdo): void
{
$stmt = $pdo->query('SELECT * FROM produit ORDER BY id');
respond(200, $stmt->fetchAll());
}
function getProduct(PDO $pdo, int $id): void
{
$stmt = $pdo->prepare('SELECT * FROM produit WHERE id = :id');
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();
if ($product === false) {
respond(404, ['message' => 'Produit introuvable']);
}
respond(200, $product);
}




