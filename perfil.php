<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>A Minha Conta - EcoGym</title>
</head>
<body>
    <h1>A Minha Conta</h1>

    <p id="estado-carregamento">A carregar dados...</p>
    <p id="erro" style="color: red; display: none;"></p>

    <dl id="dados-conta" style="display: none;">
        <dt><strong>Nome:</strong></dt>
        <dd id="info-nome"></dd>

        <dt><strong>Email:</strong></dt>
        <dd id="info-email"></dd>

        <dt><strong>Telemóvel:</strong></dt>
        <dd id="info-telemovel"></dd>

        <dt><strong>Papel:</strong></dt>
        <dd id="info-papel"></dd>

        <dt><strong>Estado da Conta:</strong></dt>
        <dd id="info-estado"></dd>
    </dl>

    <script>
        const estadoCarregamento = document.getElementById('estado-carregamento');
        const msgErro = document.getElementById('erro');
        const blocoDados = document.getElementById('dados-conta');

        async function carregarConta() {
            try {
                const response = await fetch('api/auth/me.php', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                });

                if (response.status === 401) {
                    window.location.href = 'login.php';
                    return;
                }

                const data = await response.json();

                if (!response.ok || !data.ok || !data.utilizador) {
                    throw new Error((data.erros && data.erros[0]) || 'Não foi possível carregar a conta.');
                }

                const u = data.utilizador;
                document.getElementById('info-nome').textContent = u.nome;
                document.getElementById('info-email').textContent = u.email;
                document.getElementById('info-telemovel').textContent = u.telemovel || 'Não definido';
                document.getElementById('info-papel').textContent = u.papel;
                document.getElementById('info-estado').textContent = String(u.idestado);

                estadoCarregamento.style.display = 'none';
                blocoDados.style.display = 'block';
            } catch (err) {
                estadoCarregamento.style.display = 'none';
                msgErro.textContent = err.message || 'Erro de rede ao carregar a conta.';
                msgErro.style.display = 'block';
            }
        }

        carregarConta();
    </script>
</body>
</html>