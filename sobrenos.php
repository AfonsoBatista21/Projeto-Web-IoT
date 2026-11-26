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
    <link rel="stylesheet" href="css/sobrenos.css">
    <title>Sobre Nós | EcoSports</title>
</head>
<body>

    <?php
    $activePage = 'sobrenos';
    include __DIR__ . '/header.php';
    ?>

    <main class="about-page">
        <section class="about-hero" aria-labelledby="about-title">
            <p class="about-eyebrow">Sobre nós</p>
            <h1 id="about-title">O desporto deve ser para todos.</h1>
            <p>
                A <strong>Ecosports</strong> nasceu com uma ideia simples: mudar a forma como as pessoas pagam para
                praticar desporto.
            </p>
            <p>
                Acreditamos que o acesso ao desporto não deve depender de mensalidades, contratos ou compromissos.
                Por isso, desenvolvemos um modelo de pagamento flexível, em que cada utilizador paga apenas pelo tempo
                que realmente utiliza as instalações, seja num ginásio, pavilhão desportivo ou outro espaço.
            </p>
        </section>

        <section class="about-mission" aria-labelledby="mission-title">
            <p class="about-eyebrow">01 / O nosso propósito</p>
            <h2 id="mission-title">A nossa missão</h2>
            <p>
                Tornar o desporto mais acessível, justo e flexível, eliminando as mensalidades fixas e permitindo que
                cada pessoa pague de acordo com a sua utilização.
            </p>
        </section>

        <section class="about-section" aria-labelledby="process-title">
            <div class="about-section-heading">
                <p class="about-eyebrow">02 / Sem complicações</p>
                <h2 id="process-title">Como funciona?</h2>
                <p>Com a Ecosports, o processo é simples:</p>
            </div>
            <ol class="about-steps">
                <li>
                    <span class="step-number">01</span>
                    <h3>Entrada</h3>
                    <p>Registas a tua entrada através de um cartão ou sistema digital.</p>
                </li>
                <li>
                    <span class="step-number">02</span>
                    <h3>Utilização</h3>
                    <p>Praticas desporto ao teu ritmo.</p>
                </li>
                <li>
                    <span class="step-number">03</span>
                    <h3>Saída</h3>
                    <p>Registas a saída e o sistema calcula automaticamente o tempo utilizado.</p>
                </li>
                <li>
                    <span class="step-number">04</span>
                    <h3>Pagamento</h3>
                    <p>Pagas apenas pelos minutos em que utilizaste as instalações.</p>
                </li>
            </ol>
        </section>

        <section class="about-section" aria-labelledby="benefits-title">
            <div class="about-section-heading">
                <p class="about-eyebrow">03 / A diferença Ecosports</p>
                <h2 id="benefits-title">Porque escolher a Ecosports?</h2>
            </div>
            <ul class="about-benefits">
                <li>
                    <h3>Pagamento justo</h3>
                    <p>Só pagas pelo tempo que utilizas.</p>
                </li>
                <li>
                    <h3>Flexibilidade</h3>
                    <p>Sem mensalidades ou fidelizações.</p>
                </li>
                <li>
                    <h3>Liberdade</h3>
                    <p>Utiliza as instalações quando quiseres.</p>
                </li>
                <li>
                    <h3>Transparência</h3>
                    <p>Acompanha os teus tempos de utilização e os respetivos custos.</p>
                </li>
            </ul>
        </section>

        <section class="about-tech" aria-labelledby="technology-title">
            <p class="about-eyebrow">04 / Inovação em movimento</p>
            <h2 id="technology-title">Tecnologia ao serviço do desporto</h2>
            <p>
                Através da tecnologia IoT, automatizamos o registo de entradas e saídas e o cálculo dos pagamentos,
                tornando todo o processo simples, rápido e transparente.
            </p>
            <p class="about-signoff">Ecosports — Treina ao teu ritmo. Paga apenas pelo tempo que utilizas.</p>
        </section>
    </main>

</body>
</html>