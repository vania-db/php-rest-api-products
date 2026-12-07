<?php
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['method' => $_SERVER['REQUEST_METHOD'],
'id' => $_GET['id'] ?? null]);

