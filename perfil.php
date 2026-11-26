<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
startAppSession();
appCsrfToken();
$utilizador = requireAuthenticatedUser();
$cartoes = [];
$sessoes = [];
$pagamentos = [];
$erroDashboard = false;

try {
    $pdo = appDatabaseConnection();

    $stmtCartoes = $pdo->prepare(
        'SELECT estado, data_emissao
         FROM cartoes
         WHERE idutilizador = :id
         ORDER BY data_emissao DESC'
    );
    $stmtCartoes->execute(['id' => (int) $utilizador['id']]);
    $cartoes = $stmtCartoes->fetchAll(PDO::FETCH_ASSOC);

    $stmtSessoes = $pdo->prepare(
        'SELECT hora_entrada, hora_saida, duracao_min, valor_cobrado, estado
         FROM sessoes
         WHERE idutilizador = :id
         ORDER BY hora_entrada DESC
         LIMIT 10'
    );
    $stmtSessoes->execute(['id' => (int) $utilizador['id']]);
    $sessoes = $stmtSessoes->fetchAll(PDO::FETCH_ASSOC);

    $stmtPagamentos = $pdo->prepare(
        'SELECT p.valor, p.metodo, p.estado, p.data_hora
         FROM pagamentos p
         INNER JOIN sessoes s ON s.id = p.idsessao
         WHERE s.idutilizador = :id
         ORDER BY p.data_hora DESC
         LIMIT 10'
    );
    $stmtPagamentos->execute(['id' => (int) $utilizador['id']]);
    $pagamentos = $stmtPagamentos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Falha ao carregar o dashboard do utilizador: ' . $exception->getMessage());
    http_response_code(503);
    $erroDashboard = true;
}

$activePage = '';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <title>A Minha Conta | EcoSports</title>
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main>
        <h1>A Minha Conta</h1>
        <dl>
            <dt><strong>Nome:</strong></dt>
            <dd><?= htmlspecialchars($utilizador['nome'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt><strong>Email:</strong></dt>
            <dd><?= htmlspecialchars($utilizador['email'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt><strong>Telemóvel:</strong></dt>
            <dd><?= htmlspecialchars($utilizador['telemovel'] ?? 'Não definido', ENT_QUOTES, 'UTF-8') ?></dd>
            <dt><strong>Papel:</strong></dt>
            <dd><?= htmlspecialchars($utilizador['papel'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt><strong>Estado da conta:</strong></dt>
            <dd><?= htmlspecialchars($utilizador['estado'], ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>

        <?php if ($erroDashboard): ?>
            <p role="alert">Não foi possível carregar cartões, sessões e pagamentos. Tenta novamente mais tarde.</p>
        <?php else: ?>
            <h2>Os meus cartões</h2>
            <?php if ($cartoes): ?>
                <ul>
                    <?php foreach ($cartoes as $cartao): ?>
                        <li>
                            Estado: <?= htmlspecialchars($cartao['estado'], ENT_QUOTES, 'UTF-8') ?> —
                            Emitido: <?= htmlspecialchars($cartao['data_emissao'] ?? 'Data indisponível', ENT_QUOTES, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Não tens cartões associados.</p>
            <?php endif; ?>

            <h2>As minhas sessões recentes</h2>
            <?php if ($sessoes): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Entrada</th>
                            <th>Saída</th>
                            <th>Duração (min)</th>
                            <th>Valor</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessoes as $sessao): ?>
                            <tr>
                                <td><?= htmlspecialchars($sessao['hora_entrada'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($sessao['hora_saida'] ?? 'Em curso', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($sessao['duracao_min'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($sessao['valor_cobrado'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($sessao['estado'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Ainda não tens sessões registadas.</p>
            <?php endif; ?>

            <h2>Os meus pagamentos recentes</h2>
            <?php if ($pagamentos): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Valor</th>
                            <th>Método</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagamentos as $pagamento): ?>
                            <tr>
                                <td><?= htmlspecialchars($pagamento['data_hora'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $pagamento['valor'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($pagamento['metodo'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($pagamento['estado'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Ainda não tens pagamentos registados.</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>