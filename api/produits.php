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

