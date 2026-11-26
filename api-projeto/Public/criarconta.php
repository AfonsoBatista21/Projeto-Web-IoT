<?php
declare(strict_types=1);

require_once __DIR__ . '../config/database.php';

$erros = [];
$sucesso = '';
$nome = '';
$email = '';
$telemovel = '';


$idEstadoInicial = 1;
$papelInicial = 'cliente';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telemovel = trim($_POST['telemovel'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nome === '' || mb_strlen($nome) < 2) {
        $erros[] = 'O nome deve ter pelo menos 2 caracteres.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Introduz um email válido.';
    }

    if ($telemovel !== '' && !preg_match('/^[0-9+\s()-]{7,20}$/', $telemovel)) {
        $erros[] = 'Introduz um número de telemóvel válido.';
    }

    if (strlen($password) < 8) {
        $erros[] = 'A password deve ter pelo menos 8 caracteres.';
    }

    if (empty($erros)) {
        try {
            $database = new Database();
            $pdo = $database->getConnection();

            if (!$pdo) {
                throw new RuntimeException('Ligação à base de dados indisponível.');
            }

            
            $stmtCheck = $pdo->prepare('SELECT id FROM utilizadores WHERE email = :email LIMIT 1');
            $stmtCheck->execute(['email' => $email]);

            if ($stmtCheck->fetch()) {
                $erros[] = 'Este email já está registado.';
            } else {
                // Guarda sempre em hash
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                
                $telemovelValor = ($telemovel === '') ? null : $telemovel;

                $sql = 'INSERT INTO utilizadores (nome, email, password_hash, telemovel, papel, idestado)
                        VALUES (:nome, :email, :password_hash, :telemovel, :papel, :idestado)';
                $stmtInsert = $pdo->prepare($sql);
                $stmtInsert->execute([
                    'nome' => $nome,
                    'email' => $email,
                    'password_hash' => $passwordHash,
                    'telemovel' => $telemovelValor,
                    'papel' => $papelInicial,
                    'idestado' => $idEstadoInicial,
                ]);

                $sucesso = 'Conta criada com sucesso!';
                $nome = '';
                $email = '';
                $telemovel = '';
            }
        } catch (Throwable $e) {
            $erros[] = 'Ocorreu um erro ao criar a conta.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Criar Conta - EcoGym</title>
</head>
<body>
    <h1>Criar Conta</h1>

    <?php if (!empty($erros)): ?>
        <ul style="color: red;">
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($sucesso)): ?>
        <p style="color: green;"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="criarconta.php">
        <div>
            <label for="nome">Nome:</label><br>
            <input type="text" id="nome" name="nome" maxlength="100"
                   value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <br>
        <div>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" maxlength="150"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <br>
        <div>
            <label for="telemovel">Telemóvel (opcional):</label><br>
            <input type="text" id="telemovel" name="telemovel" maxlength="20"
                   value="<?= htmlspecialchars($telemovel, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <br>
        <div>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" minlength="8" required>
        </div>
        <br>
        <button type="submit">Criar Conta</button>
    </form>
</body>
</html>