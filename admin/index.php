<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
startAppSession();
appCsrfToken();
$utilizador = requireAuthenticatedUser('../login.php', 'admin');

try {
    $stmt = appDatabaseConnection()->query(
        "SELECT
            (SELECT COUNT(*) FROM utilizadores WHERE estado = 'ativo') AS utilizadores_ativos,
            (SELECT COUNT(*) FROM cartoes WHERE estado = 'ativo') AS cartoes_ativos,
            (SELECT COUNT(*) FROM sessoes WHERE estado = 'aberta') AS sessoes_abertas,
            (SELECT COUNT(*) FROM pagamentos WHERE estado = 'pendente') AS pagamentos_pendentes"
    );
    $resumo = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Falha ao carregar o dashboard de administração: ' . $exception->getMessage());
    http_response_code(503);
    $resumo = false;
}

$navPrefix = '../';
$activePage = '';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css">
    <title>Backoffice | EcoSports</title>
</head>
<body>
    <?php include __DIR__ . '/../header.php'; ?>

    <main>
        <h1>Backoffice</h1>
        <p>Bem-vindo, <?= htmlspecialchars($utilizador['nome'], ENT_QUOTES, 'UTF-8') ?>.</p>

        <?php if ($resumo): ?>
            <h2>Resumo</h2>
            <dl>
                <dt>Utilizadores ativos</dt>
                <dd><?= (int) $resumo['utilizadores_ativos'] ?></dd>
                <dt>Cartões ativos</dt>
                <dd><?= (int) $resumo['cartoes_ativos'] ?></dd>
                <dt>Sessões abertas</dt>
                <dd><?= (int) $resumo['sessoes_abertas'] ?></dd>
                <dt>Pagamentos pendentes</dt>
                <dd><?= (int) $resumo['pagamentos_pendentes'] ?></dd>
            </dl>
        <?php else: ?>
            <p role="alert">Não foi possível carregar o resumo. Tenta novamente mais tarde.</p>
        <?php endif; ?>
    </main>
</body>
</html>
