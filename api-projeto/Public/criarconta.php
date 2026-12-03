<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'erros' => ['Método não permitido. Usa POST.'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput ?: '', true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'erros' => ['Corpo do pedido JSON inválido.'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$nome = trim((string) ($data['nome'] ?? ''));
$email = trim((string) ($data['email'] ?? ''));
$telemovel = trim((string) ($data['telemovel'] ?? ''));
$password = (string) ($data['password'] ?? '');

$estadoInicial = 'ativo';
$papelInicial = 'cliente';
$erros = [];

if ($nome === '' || mb_strlen($nome) < 2) {
    $erros[] = 'O nome deve ter pelo menos 2 caracteres.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Introduz um email válido.';
}

if ($telemovel !== '' && !preg_match('/^[0-9+\s()-]{7,20}$/', $telemovel)) {
    $erros[] = 'Introduz um número de telemóvel válido.';
}

if (strlen($password) < 8) {
    $erros[] = 'A password deve ter pelo menos 8 caracteres.';
}

if (!empty($erros)) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'erros' => $erros,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo) {
        throw new RuntimeException('Ligação à base de dados indisponível.');
    }

    $stmtCheck = $pdo->prepare('SELECT id FROM utilizadores WHERE email = :email LIMIT 1');
    $stmtCheck->execute(['email' => $email]);

    if ($stmtCheck->fetch()) {
        http_response_code(409);
        echo json_encode([
            'ok' => false,
            'erros' => ['Este email já está registado.'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $telemovelValor = ($telemovel === '') ? null : $telemovel;

    $sql = 'INSERT INTO utilizadores (nome, email, password_hash, telemovel, papel, estado)
            VALUES (:nome, :email, :password_hash, :telemovel, :papel, :estado)';
    $stmtInsert = $pdo->prepare($sql);
    $stmtInsert->execute([
        'nome' => $nome,
        'email' => $email,
        'password_hash' => $passwordHash,
        'telemovel' => $telemovelValor,
        'papel' => $papelInicial,
        'estado' => $estadoInicial,
    ]);

    http_response_code(201);
    echo json_encode([
        'ok' => true,
        'mensagem' => 'Conta criada com sucesso!',
        'id' => (int) $pdo->lastInsertId(),
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('Falha ao criar conta: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'erros' => ['Ocorreu um erro ao criar a conta.'],
    ], JSON_UNESCAPED_UNICODE);
}