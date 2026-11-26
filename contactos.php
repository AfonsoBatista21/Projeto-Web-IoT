<?php
require_once __DIR__ . '/includes/auth.php';
startAppSession();
appCsrfToken();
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

            <form>
                <div class="form-field">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" placeholder="O seu nome" required>
                </div>

                <div class="form-field">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" placeholder="nome@exemplo.com" required>
                </div>

                <div class="form-field">
                    <label for="mensagem">Mensagem</label>
                    <textarea id="mensagem" rows="5" placeholder="Escreva a sua mensagem..." required></textarea>
                </div>

                <button type="submit" class="submit-button">Enviar</button>
            </form>

            <div class="contact-footer">
                <small>Ou envie e-mail para: <a href="mailto:contactos@ecosports.pt">contactos@ecosports.pt</a></small>
            </div>
        </div>
    </main>

</body>

</html>