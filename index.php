<?php
require_once __DIR__ . '/includes/auth.php';
startAppSession();
appCsrfToken();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <title>EcoSports | Paga apenas pelo tempo que utilizas</title>
</head>
<body>
    <?php
    $activePage = 'index';
    include __DIR__ . '/header.php';
    ?>

    <main>
        <section class="hero">
            <p class="hero-eyebrow">Desporto à tua medida</p>
            <h1>Paga pelo tempo que utilizas.</h1>
            <p class="hero-description">
                Usa ginásios e pavilhões desportivos sem mensalidades: paga apenas pelos minutos ou horas em que
                utilizas o espaço.
            </p>
            <a class="hero-link" href="sobrenos.php">Saber mais</a>
        </section>
    </main>
</body>
</html>