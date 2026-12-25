<?php
header('Content-Type: application/json');
$token = $_SERVER['HTTP_CSRF_TOKEN'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit(json_encode(['error' => 'Token CSRF salah.']));
}