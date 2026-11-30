<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
startAppSession();
appCsrfToken();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/criarconta.css">
    <title>Criar Conta - EcoGym</title>
</head>
<body>
    <?php
    $activePage = '';
    include __DIR__ . '/header.php';
    ?>

    <main class="criar-conta-page">
        <section class="criar-conta-card" aria-labelledby="criar-conta-title">
            <p class="criar-conta-eyebrow">EcoSports</p>
            <h1 id="criar-conta-title">Criar Conta</h1>
            <p class="criar-conta-intro">Preenche os dados abaixo para começares a usar a plataforma.</p>

            <ul id="erros" class="criar-conta-errors" role="alert" hidden></ul>
            <p id="sucesso" class="criar-conta-success" role="status" hidden></p>

            <form id="form-criar-conta" method="POST" action="api-projeto/Public/criarconta.php">
                <div class="form-field">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" maxlength="100" autocomplete="name" required>
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="150" autocomplete="email" required>
                </div>
                <div class="form-field">
                    <label for="telemovel">Telemóvel <span>(opcional)</span></label>
                    <input type="text" id="telemovel" name="telemovel" maxlength="20" autocomplete="tel">
                </div>
                <div class="form-field">
                    <label for="password">Palavra-passe</label>
                    <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
                    <small>Mínimo de 8 caracteres.</small>
                </div>
                <button class="submit-button" type="submit">Criar Conta</button>
            </form>

            <p class="criar-conta-footer">
                Já tens conta?
                <a href="login.php">Iniciar sessão</a>
            </p>
        </section>
    </main>

    <script>
        const form = document.getElementById('form-criar-conta');
        const listaErros = document.getElementById('erros');
        const msgSucesso = document.getElementById('sucesso');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            listaErros.innerHTML = '';
            listaErros.hidden = true;
            msgSucesso.textContent = '';
            msgSucesso.hidden = true;

            const payload = {
                nome: form.nome.value.trim(),
                email: form.email.value.trim(),
                telemovel: form.telemovel.value.trim(),
                password: form.password.value,
            };

            try {
                const response = await fetch('api-projeto/Public/criarconta.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (response.ok && data.ok) {
                    msgSucesso.textContent = data.mensagem || 'Conta criada com sucesso!';
                    msgSucesso.hidden = false;
                    form.reset();
                    return;
                }

                const erros = Array.isArray(data.erros) && data.erros.length > 0
                    ? data.erros
                    : ['Não foi possível criar a conta.'];

                erros.forEach((erro) => {
                    const li = document.createElement('li');
                    li.textContent = erro;
                    listaErros.appendChild(li);
                });
                listaErros.hidden = false;
            } catch (_) {
                const li = document.createElement('li');
                li.textContent = 'Erro de rede ao comunicar com o servidor.';
                listaErros.appendChild(li);
                listaErros.hidden = false;
            }
        });
    </script>
</body>
</html>