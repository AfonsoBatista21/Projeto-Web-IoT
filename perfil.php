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
    <link rel="stylesheet" href="css/perfil.css">
    <title>A Minha Conta | EcoSports</title>
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="account-page">
        <div class="account-heading">
            <p class="account-eyebrow">Área pessoal</p>
            <h1>A Minha Conta</h1>
            <p>Consulta os teus dados, cartões e atividade recente.</p>
        </div>

        <section class="account-section" aria-labelledby="account-details-title">
            <h2 id="account-details-title">Os meus dados</h2>
            <dl class="account-details">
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
        </section>

        <?php if ($erroDashboard): ?>
            <p class="account-error" role="alert">Não foi possível carregar cartões, sessões e pagamentos. Tenta novamente mais tarde.</p>
        <?php else: ?>
            <section class="account-section" aria-labelledby="account-cards-title">
                <h2 id="account-cards-title">Os meus cartões</h2>
                <?php if ($cartoes): ?>
                    <ul class="account-card-list">
                        <?php foreach ($cartoes as $cartao): ?>
                            <li>
                                <span class="account-card-status"><?= htmlspecialchars($cartao['estado'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span>Emitido: <?= htmlspecialchars($cartao['data_emissao'] ?? 'Data indisponível', ENT_QUOTES, 'UTF-8') ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="account-empty">Não tens cartões associados.</p>
                <?php endif; ?>
            </section>

            <section class="account-section" aria-labelledby="account-sessions-title">
                <h2 id="account-sessions-title">As minhas sessões recentes</h2>
                <?php if ($sessoes): ?>
                    <div class="account-table-wrap">
                        <table class="account-table">
                            <thead>
                                <tr>
                                    <th scope="col">Entrada</th>
                                    <th scope="col">Saída</th>
                                    <th scope="col">Duração (min)</th>
                                    <th scope="col">Valor</th>
                                    <th scope="col">Estado</th>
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
                    </div>
                <?php else: ?>
                    <p class="account-empty">Ainda não tens sessões registadas.</p>
                <?php endif; ?>
            </section>

            <section class="account-section" aria-labelledby="account-payments-title">
                <h2 id="account-payments-title">Os meus pagamentos recentes</h2>
                <?php if ($pagamentos): ?>
                    <div class="account-table-wrap">
                        <table class="account-table">
                            <thead>
                                <tr>
                                    <th scope="col">Data</th>
                                    <th scope="col">Valor</th>
                                    <th scope="col">Método</th>
                                    <th scope="col">Estado</th>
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
                    </div>
                <?php else: ?>
                    <p class="account-empty">Ainda não tens pagamentos registados.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>