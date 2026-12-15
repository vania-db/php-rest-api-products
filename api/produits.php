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



function readProduct(): array
{
$type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
if ($type !== 'application/json') {
respond(415, ['message' => 'JSON attendu']);
}
try {
$data = json_decode(file_get_contents('php://input'),
true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
respond(400, ['message' => 'JSON invalide']);
}
if (!is_array($data)) {
respond(400, ['message' => 'Objet JSON attendu']);
}
return $data;
}

function validateProduct(array $data): array
{
$name = $data['name'] ?? null;
$description = $data['description'] ?? null;
$price = $data['price'] ?? null;
$category = $data['category_id'] ?? null;
if (!is_string($name) || trim($name) === ''
|| mb_strlen($name) > 256
|| !is_string($description) || trim($description) === ''
|| strlen($description) > 65535
|| (!is_int($price) && !is_float($price))
|| $price < 0 || $price > 99999999.99
|| round($price, 2) != $price
|| !is_int($category) || $category < 1
|| $category > 2147483647) {
respond(400, ['message' => 'Donnees produit invalides']);
}
return [
'name' => trim($name), 'description' => $description,
'price' => $price, 'category_id' => $category
];
}


function addProduct(PDO $pdo): void
{
$data = validateProduct(readProduct());
$sql = 'INSERT INTO produit (name, description, price, category_id)
VALUES (:name, :description, :price, :category_id)';
$stmt = $pdo->prepare($sql);
$stmt->execute($data);
$id = (int) $pdo->lastInsertId();
header('Location: /php-rest-api-products/api/produits/' . $id);
respond(201, ['id' => $id, 'message' => 'Produit ajoute']);
}

function updateProduct(PDO $pdo, int $id): void
{
$data = validateProduct(readProduct());
$stmt = $pdo->prepare('SELECT id FROM produit WHERE id = :id');
$stmt->execute(['id' => $id]);
if ($stmt->fetch() === false) {
respond(404, ['message' => 'Produit introuvable']);
}
$sql = 'UPDATE produit SET name = :name,
description = :description, price = :price,
category_id = :category_id WHERE id = :id';
$stmt = $pdo->prepare($sql);
$data['id'] = $id;
$stmt->execute($data);
respond(200, ['message' => 'Produit mis a jour']);
}

function deleteProduct(PDO $pdo, int $id): void
{
$stmt = $pdo->prepare('DELETE FROM produit WHERE id = :id');
$stmt->execute(['id' => $id]);
if ($stmt->rowCount() === 0) {
respond(404, ['message' => 'Produit introuvable']);
}
respond(204);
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


case 'POST':
if ($id !== null) {
header('Allow: GET, PUT, DELETE');
respond(405, ['message' => 'Methode non autorisee']);
}
addProduct($pdo);
break;

case 'PUT':
if ($id === null) {
header('Allow: GET, POST');
respond(405, ['message' => 'Methode non autorisee']);
}
updateProduct($pdo, $id);
break;

case 'DELETE':
if ($id === null) {
header('Allow: GET, POST');
respond(405, ['message' => 'Methode non autorisee']);
}
deleteProduct($pdo, $id);
break;


default:
header('Allow: ' . ($id === null ? 'GET, POST' : 'GET, PUT, DELETE'));
respond(405, ['message' => 'Methode non autorisee']);
}
} catch (PDOException $e) {
error_log($e->getMessage());
respond(500, ['message' => 'Erreur interne']);
}




