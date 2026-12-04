<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
startAppSession();
appCsrfToken();
$utilizador = requireAuthenticatedUser();
$modoEdicao = ($_GET['editar'] ?? '') === '1';
$erroDados = '';
$feedbackPerfil = $_SESSION['perfil_feedback'] ?? null;
unset($_SESSION['perfil_feedback']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modoEdicao = true;
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        $erroDados = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $nif = trim((string) ($_POST['nif'] ?? ''));
        $telemovel = trim((string) ($_POST['telemovel'] ?? ''));

        $utilizador['nome'] = $nome;
        $utilizador['email'] = $email;
        $utilizador['nif'] = $nif;
        $utilizador['telemovel'] = $telemovel;

        if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
            http_response_code(422);
            $erroDados = 'O nome deve ter entre 2 e 100 caracteres.';
        } elseif (
            !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 150
        ) {
            http_response_code(422);
            $erroDados = 'Introduz um email válido com até 150 caracteres.';
        } elseif ($nif !== '' && !preg_match('/^\d{9}$/', $nif)) {
            http_response_code(422);
            $erroDados = 'O NIF deve ter exatamente 9 dígitos.';
        } elseif ($telemovel !== '' && !preg_match('/^[0-9+\s()-]{7,20}$/', $telemovel)) {
            http_response_code(422);
            $erroDados = 'Introduz um número de telemóvel válido.';
        } else {
            try {
                $pdo = appDatabaseConnection();
                $stmtCheck = $pdo->prepare(
                    'SELECT id FROM utilizadores WHERE email = :email AND id <> :id LIMIT 1'
                );
                $stmtCheck->execute([
                    'email' => $email,
                    'id' => (int) $utilizador['id'],
                ]);

                if ($stmtCheck->fetch()) {
                    http_response_code(409);
                    $erroDados = 'Este email já está associado a outra conta.';
                } else {
                    $stmtUpdate = $pdo->prepare(
                        'UPDATE utilizadores
                         SET nome = :nome, email = :email, nif = :nif, telemovel = :telemovel
                         WHERE id = :id'
                    );
                    $stmtUpdate->execute([
                        'nome' => $nome,
                        'email' => $email,
                        'nif' => $nif,
                        'telemovel' => $telemovel === '' ? null : $telemovel,
                        'id' => (int) $utilizador['id'],
                    ]);

                    $_SESSION['nome'] = $nome;
                    $_SESSION['perfil_feedback'] = 'Os teus dados foram atualizados.';
                    header('Location: perfil.php');
                    exit;
                }
            } catch (PDOException $exception) {
                error_log('Falha ao atualizar os dados do utilizador: ' . $exception->getMessage());
                http_response_code(503);
                $erroDados = 'Não foi possível guardar os dados agora. Tenta novamente mais tarde.';
            }
        }
    }
}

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
    <link rel="stylesheet" href="css/perfil.css?v=3">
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
            <div class="account-section-heading">
                <h2 id="account-details-title">Os meus dados</h2>
                <?php if ($modoEdicao): ?>
                    <a class="account-edit-cancel" href="perfil.php">Cancelar</a>
                <?php else: ?>
                    <a class="account-edit-button" href="perfil.php?editar=1" aria-label="Editar os meus dados" title="Editar os meus dados">✏️</a>
                <?php endif; ?>
            </div>

            <?php if ($feedbackPerfil): ?>
                <p class="account-form-message account-form-success" role="status"><?= htmlspecialchars($feedbackPerfil, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($erroDados !== ''): ?>
                <p class="account-form-message" role="alert"><?= htmlspecialchars($erroDados, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($modoEdicao): ?>
                <form class="account-edit-form" method="POST" action="perfil.php?editar=1">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(appCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="account-edit-fields">
                        <div class="account-form-field">
                            <label for="nome">Nome</label>
                            <input type="text" id="nome" name="nome" maxlength="100" autocomplete="name" value="<?= htmlspecialchars((string) $utilizador['nome'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="account-form-field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" maxlength="150" autocomplete="email" value="<?= htmlspecialchars((string) $utilizador['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="account-form-field">
                            <label for="nif">NIF <span>(opcional)</span></label>
                            <input type="text" id="nif" name="nif" maxlength="9" pattern="[0-9]{9}" inputmode="numeric" autocomplete="off" value="<?= htmlspecialchars((string) ($utilizador['nif'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <small>Introduz os 9 dígitos do NIF.</small>
                        </div>
                        <div class="account-form-field">
                            <label for="telemovel">Telemóvel <span>(opcional)</span></label>
                            <input type="tel" id="telemovel" name="telemovel" maxlength="20" autocomplete="tel" value="<?= htmlspecialchars((string) ($utilizador['telemovel'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>
                    <button class="account-form-submit" type="submit">Guardar alterações</button>
                </form>
            <?php else: ?>
                <dl class="account-details">
                    <dt><strong>Nome:</strong></dt>
                    <dd><?= htmlspecialchars($utilizador['nome'], ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt><strong>Email:</strong></dt>
                    <dd><?= htmlspecialchars($utilizador['email'], ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt><strong>NIF:</strong></dt>
                    <dd><?= htmlspecialchars(trim((string) ($utilizador['nif'] ?? '')) !== '' ? (string) $utilizador['nif'] : 'Não definido', ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt><strong>Telemóvel:</strong></dt>
                    <dd><?= htmlspecialchars($utilizador['telemovel'] ?? 'Não definido', ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt><strong>Papel:</strong></dt>
                    <dd><?= htmlspecialchars($utilizador['papel'], ENT_QUOTES, 'UTF-8') ?></dd>
                    <dt><strong>Estado da conta:</strong></dt>
                    <dd><?= htmlspecialchars($utilizador['estado'], ENT_QUOTES, 'UTF-8') ?></dd>
                </dl>
            <?php endif; ?>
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