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


try {
require __DIR__ . '/db_connect.php';
$method = $_SERVER['REQUEST_METHOD'];
$id = null;
if (isset($_GET['id'])) {
$id = filter_var($_GET['id'], FILTER_VALIDATE_INT,
['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
if ($id === false) {
respond(400, ['message' => 'Identifiant invalide']);
}
}
switch ($method) {
case 'GET':
if ($id === null) {
getProducts($pdo);
} else {
getProduct($pdo, $id);
}
break;
default:
header('Allow: ' . ($id === null ? 'GET, POST' : 'GET, PUT, DELETE'));
respond(405, ['message' => 'Methode non autorisee']);
}
} catch (PDOException $e) {
error_log($e->getMessage());
respond(500, ['message' => 'Erreur interne']);
}




