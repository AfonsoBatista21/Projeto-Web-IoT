<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Criar Conta - EcoGym</title>
</head>
<body>
    <h1>Criar Conta</h1>

    <ul id="erros" style="color: red; display: none;"></ul>
    <p id="sucesso" style="color: green; display: none;"></p>

    <form id="form-criar-conta" method="POST" action="api/criar-conta.php">
        <div>
            <label for="nome">Nome:</label><br>
            <input type="text" id="nome" name="nome" maxlength="100" required>
        </div>
        <br>
        <div>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" maxlength="150" required>
        </div>
        <br>
        <div>
            <label for="telemovel">Telemóvel (opcional):</label><br>
            <input type="text" id="telemovel" name="telemovel" maxlength="20">
        </div>
        <br>
        <div>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" minlength="8" required>
        </div>
        <br>
        <button type="submit">Criar Conta</button>
    </form>

    <script>
        const form = document.getElementById('form-criar-conta');
        const listaErros = document.getElementById('erros');
        const msgSucesso = document.getElementById('sucesso');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            listaErros.innerHTML = '';
            listaErros.style.display = 'none';
            msgSucesso.textContent = '';
            msgSucesso.style.display = 'none';

            const payload = {
                nome: form.nome.value.trim(),
                email: form.email.value.trim(),
                telemovel: form.telemovel.value.trim(),
                password: form.password.value,
            };

            try {
                const response = await fetch('api/criar-conta.php', {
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
                    msgSucesso.style.display = 'block';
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
                listaErros.style.display = 'block';
            } catch (_) {
                const li = document.createElement('li');
                li.textContent = 'Erro de rede ao comunicar com o servidor.';
                listaErros.appendChild(li);
                listaErros.style.display = 'block';
            }
        });
    </script>
</body>
</html>