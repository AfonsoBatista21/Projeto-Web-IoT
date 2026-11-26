<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
startAppSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$token = (string) ($_POST['csrf_token'] ?? '');

if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit('Pedido inválido.');
}

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(
    session_name(),
    '',
    time() - 42000,
    $cookie['path'],
    $cookie['domain'],
    $cookie['secure'],
    $cookie['httponly']
);
session_destroy();

header('Location: index.php');
exit;
