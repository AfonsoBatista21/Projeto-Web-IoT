<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'erros' => ['Método não permitido. Usa GET.'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$userId = $_SESSION['user_id'] ?? null;

if (!is_int($userId) && !ctype_digit((string) $userId)) {
    http_response_code(401);
    echo json_encode([
        'ok' => false,
        'erros' => ['Não autenticado.'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo) {
        throw new RuntimeException('Ligação à base de dados indisponível.');
    }

    $sql = 'SELECT id, nome, email, telemovel, papel, estado
            FROM utilizadores
            WHERE id = :id
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => (int) $userId]);
    $utilizador = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilizador || $utilizador['estado'] !== 'ativo') {
        $_SESSION = [];
        session_destroy();
        http_response_code(401);
        echo json_encode([
            'ok' => false,
            'erros' => ['Sessão inválida ou utilizador não encontrado.'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        'ok' => true,
        'utilizador' => [
            'id' => (int) $utilizador['id'],
            'nome' => $utilizador['nome'],
            'email' => $utilizador['email'],
            'telemovel' => $utilizador['telemovel'],
            'papel' => $utilizador['papel'],
            'estado' => $utilizador['estado'],
        ],
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'erros' => ['Erro ao obter os dados da conta.'],
    ], JSON_UNESCAPED_UNICODE);
}