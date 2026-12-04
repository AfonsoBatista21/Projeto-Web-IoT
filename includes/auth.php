<?php
declare(strict_types=1);

require_once __DIR__ . '/../api-projeto/config/database.php';

function startAppSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function appCsrfToken(): string
{
    startAppSession();

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function appDatabaseConnection(): PDO
{
    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo instanceof PDO) {
        throw new RuntimeException('Ligação à base de dados indisponível.');
    }

    return $pdo;
}

function requireAuthenticatedUser(string $loginPath = 'login.php', ?string $requiredRole = null): array
{
    startAppSession();
    $userId = $_SESSION['user_id'] ?? null;

    if (!is_int($userId) && !(is_string($userId) && ctype_digit($userId))) {
        header('Location: ' . $loginPath);
        exit;
    }

    try {
        $stmt = appDatabaseConnection()->prepare(
            'SELECT id, nome, email, nif, telemovel, papel, estado
             FROM utilizadores
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => (int) $userId]);
        $utilizador = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $exception) {
        error_log('Falha ao validar a sessão do utilizador: ' . $exception->getMessage());
        http_response_code(503);
        exit('Serviço temporariamente indisponível.');
    }

    if (!$utilizador || $utilizador['estado'] !== 'ativo') {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . $loginPath);
        exit;
    }

    if ($utilizador['papel'] !== 'cliente' && $utilizador['papel'] !== 'admin') {
        http_response_code(403);
        exit('Papel de utilizador inválido.');
    }

    $_SESSION['user_id'] = (int) $utilizador['id'];
    $_SESSION['papel'] = $utilizador['papel'];
    $_SESSION['nome'] = $utilizador['nome'];

    if ($requiredRole !== null && $utilizador['papel'] !== $requiredRole) {
        http_response_code(403);
        exit('Não tens autorização para aceder a esta página.');
    }

    return $utilizador;
}
