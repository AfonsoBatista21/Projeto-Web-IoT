<?php
require_once __DIR__ . '/includes/auth.php';
startAppSession();
appCsrfToken();

$feedback = $_SESSION['contact_feedback'] ?? null;
unset($_SESSION['contact_feedback']);

$erroFormulario = '';
$nome = '';
$email = '';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        $erroFormulario = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $mensagem = trim((string) ($_POST['mensagem'] ?? ''));

        if ($nome === '' || mb_strlen($nome) > 100) {
            $erroFormulario = 'Introduz o teu nome (máximo de 100 caracteres).';
        } elseif (
            !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 254
        ) {
            $erroFormulario = 'Introduz um endereço de email válido.';
        } elseif ($mensagem === '' || mb_strlen($mensagem) > 5000) {
            $erroFormulario = 'A mensagem é obrigatória e deve ter até 5000 caracteres.';
        } else {
            $assunto = mb_encode_mimeheader('Nova mensagem do formulário EcoSports', 'UTF-8');
            $corpo = "Nome: {$nome}\r\nEmail: {$email}\r\n\r\nMensagem:\r\n{$mensagem}";
            $cabecalhos = implode("\r\n", [
                'From: EcoSports <ecosportsofficial1@gmail.com>',
                'Reply-To: ' . $email,
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
            ]);

            if (mail('ecosportsofficial1@gmail.com', $assunto, $corpo, $cabecalhos)) {
                $_SESSION['contact_feedback'] = [
                    'type' => 'success',
                    'message' => 'Mensagem enviada. Obrigado por entrares em contacto!',
                ];
                header('Location: contactos.php');
                exit;
            }

            error_log('Falha ao enviar mensagem de contacto através do mail().');
            http_response_code(503);
            $erroFormulario = 'Não foi possível enviar a mensagem agora. Tenta novamente mais tarde.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos | EcoSports</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/contactos.css?v=2">
</head>
<body>

    <?php
    $activePage = 'contactos';
    include __DIR__ . '/header.php';
    ?>

    <main class="contact-page">
        <div class="contact-card">
            <h1>Fale connosco</h1>
            <p class="contact-intro">Envie a sua mensagem. Respondemos assim que possível.</p>

            <?php if ($feedback): ?>
                <p class="contact-feedback contact-feedback-success" role="status">
                    <?= htmlspecialchars($feedback['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if ($erroFormulario !== ''): ?>
                <p class="contact-feedback contact-feedback-error" role="alert">
                    <?= htmlspecialchars($erroFormulario, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="contactos.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(appCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" maxlength="100" value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>" placeholder="O seu nome" required>
                </div>

                <div class="form-field">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" maxlength="254" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="nome@exemplo.com" required>
                </div>

                <div class="form-field">
                    <label for="mensagem">Mensagem</label>
                    <textarea id="mensagem" name="mensagem" rows="5" maxlength="5000" placeholder="Escreva a sua mensagem..." required><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <button type="submit" class="submit-button">Enviar</button>
            </form>

            <div class="contact-footer">
                <small>Ou envie e-mail para: <a href="mailto:ecosportsofficial1@gmail.com">ecosportsofficial1@gmail.com</a></small>
            </div>
        </div>
    </main>

</body>

</html>