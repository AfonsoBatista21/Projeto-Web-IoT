<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
startAppSession();

if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $utilizador = requireAuthenticatedUser();
    header('Location: ' . ($utilizador['papel'] === 'admin' ? 'admin/index.php' : 'perfil.php'));
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        $erro = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $erro = 'Email ou palavra-passe incorretos.';
        } else {
            try {
                $stmt = appDatabaseConnection()->prepare(
                    'SELECT id, nome, password_hash, papel, estado
                     FROM utilizadores
                     WHERE email = :email
                     LIMIT 1'
                );
                $stmt->execute(['email' => $email]);
                $utilizador = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $exception) {
                error_log('Falha ao iniciar sessão: ' . $exception->getMessage());
                http_response_code(503);
                $erro = 'Serviço temporariamente indisponível. Tenta novamente mais tarde.';
                $utilizador = false;
            }

            if (
                $utilizador
                && $utilizador['estado'] === 'ativo'
                && in_array($utilizador['papel'], ['cliente', 'admin'], true)
                && password_verify($password, $utilizador['password_hash'])
            ) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $utilizador['id'];
                $_SESSION['nome'] = $utilizador['nome'];
                $_SESSION['papel'] = $utilizador['papel'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: ' . ($utilizador['papel'] === 'admin' ? 'admin/index.php' : 'perfil.php'));
                exit;
            }

            if (http_response_code() !== 503) {
                $erro = 'Email ou palavra-passe incorretos.';
            }
        }
    }
}

$activePage = '';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/login.css">
    <title>Login | EcoSports</title>
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <p class="login-eyebrow">EcoSports</p>
            <h1 id="login-title">Iniciar sessão</h1>
            <p class="login-intro">Acede à tua conta para consultar os teus dados.</p>

            <?php if ($erro !== ''): ?>
                <p class="login-error" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(appCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" autocomplete="email" required>
                </div>
                <div class="form-field">
                    <label for="password">Palavra-passe</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button class="submit-button" type="submit">Entrar</button>
            </form>

            <p class="login-footer">
                Ainda não tens conta?
                <a href="criarconta.php">Criar conta</a>
            </p>
        </section>
    </main>
</body>
</html>
