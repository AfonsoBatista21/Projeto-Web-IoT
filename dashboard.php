<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
startAppSession();
$utilizador = requireAuthenticatedUser();
$resumo = false;
$sessoes = [];

try {
    $pdo = appDatabaseConnection();
    $stmtResumo = $pdo->prepare(
        "SELECT
            (SELECT COUNT(*) FROM cartoes
             WHERE idutilizador = :id_cartoes AND estado = 'ativo') AS cartoes_ativos,
            (SELECT COUNT(*) FROM sessoes
             WHERE idutilizador = :id_abertas AND estado = 'aberta') AS sessoes_abertas,
            (SELECT COUNT(*) FROM sessoes
             WHERE idutilizador = :id_fechadas AND estado = 'fechada') AS sessoes_concluidas,
            (SELECT COALESCE(SUM(p.valor), 0)
             FROM pagamentos p
             INNER JOIN sessoes s ON s.id = p.idsessao
             WHERE s.idutilizador = :id_pagamentos AND p.estado = 'pago') AS total_pago"
    );
    $stmtResumo->execute([
        'id_cartoes' => (int) $utilizador['id'],
        'id_abertas' => (int) $utilizador['id'],
        'id_fechadas' => (int) $utilizador['id'],
        'id_pagamentos' => (int) $utilizador['id'],
    ]);
    $resumo = $stmtResumo->fetch(PDO::FETCH_ASSOC);

    $stmtSessoes = $pdo->prepare(
        'SELECT hora_entrada, hora_saida, duracao_min, valor_cobrado, estado
         FROM sessoes
         WHERE idutilizador = :id
         ORDER BY hora_entrada DESC
         LIMIT 5'
    );
    $stmtSessoes->execute(['id' => (int) $utilizador['id']]);
    $sessoes = $stmtSessoes->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Falha ao carregar o dashboard do utilizador: ' . $exception->getMessage());
    http_response_code(503);
    $resumo = false;
}

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <title>Dashboard | EcoSports</title>
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="dashboard-page">
        <section class="dashboard-heading" aria-labelledby="dashboard-title">
            <p class="dashboard-eyebrow">A tua atividade</p>
            <h1 id="dashboard-title">Olá, <?= htmlspecialchars($utilizador['nome'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Consulta rapidamente os teus cartões e a atividade recente no EcoSports.</p>
        </section>

        <?php if ($resumo): ?>
            <section aria-labelledby="summary-title">
                <h2 class="dashboard-section-title" id="summary-title">Resumo</h2>
                <div class="dashboard-grid">
                    <article class="dashboard-card">
                        <h3>Cartões ativos</h3>
                        <p class="dashboard-value"><?= (int) $resumo['cartoes_ativos'] ?></p>
                        <p class="dashboard-detail">Prontos a utilizar</p>
                    </article>
                    <article class="dashboard-card dashboard-card-highlight">
                        <h3>Sessões em curso</h3>
                        <p class="dashboard-value"><?= (int) $resumo['sessoes_abertas'] ?></p>
                        <p class="dashboard-detail">Treinos atualmente ativos</p>
                    </article>
                    <article class="dashboard-card">
                        <h3>Treinos concluídos</h3>
                        <p class="dashboard-value"><?= (int) $resumo['sessoes_concluidas'] ?></p>
                        <p class="dashboard-detail">Sessões fechadas</p>
                    </article>
                    <article class="dashboard-card">
                        <h3>Total pago</h3>
                        <p class="dashboard-value dashboard-value-currency"><?= number_format((float) $resumo['total_pago'], 2, ',', '.') ?> €</p>
                        <p class="dashboard-detail">Pagamentos confirmados</p>
                    </article>
                </div>
            </section>

            <section class="dashboard-activity" aria-labelledby="activity-title">
                <div class="dashboard-activity-heading">
                    <h2 class="dashboard-section-title" id="activity-title">Sessões recentes</h2>
                    <a href="perfil.php">Ver a minha conta</a>
                </div>

                <?php if ($sessoes): ?>
                    <div class="dashboard-table-wrap">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th scope="col">Entrada</th>
                                    <th scope="col">Duração</th>
                                    <th scope="col">Valor</th>
                                    <th scope="col">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sessoes as $sessao): ?>
                                    <tr>
                                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($sessao['hora_entrada'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= $sessao['duracao_min'] === null ? 'Em curso' : (int) $sessao['duracao_min'] . ' min' ?></td>
                                        <td><?= $sessao['valor_cobrado'] === null ? '—' : number_format((float) $sessao['valor_cobrado'], 2, ',', '.') . ' €' ?></td>
                                        <td><span class="dashboard-status"><?= htmlspecialchars($sessao['estado'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="dashboard-empty">Ainda não tens sessões registadas.</p>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <p class="dashboard-error" role="alert">Não foi possível carregar o teu resumo. Tenta novamente mais tarde.</p>
        <?php endif; ?>
    </main>
</body>
</html>
