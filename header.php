<?php
$navPrefix = $navPrefix ?? '';
$activePage = $activePage ?? '';
$isLoggedIn = isset($_SESSION['user_id'], $_SESSION['papel']);
$safeNavPrefix = htmlspecialchars($navPrefix, ENT_QUOTES, 'UTF-8');
?>
<header>
    <nav class="site-nav" aria-label="Navegação principal">
        <a class="site-brand" href="<?= $safeNavPrefix ?>index.php" aria-label="EcoSports - página inicial">
            <img src="<?= $safeNavPrefix ?>imagens/1.png" alt="EcoSports">
        </a>
        <ul class="site-nav-links">
            <li>
                <a href="<?= $safeNavPrefix ?>index.php"<?php if ($activePage === 'index'): ?> class="current" aria-current="page"<?php endif; ?>>Início</a>
            </li>
            <li>
                <a href="<?= $safeNavPrefix ?>sobrenos.php"<?php if ($activePage === 'sobrenos'): ?> class="current" aria-current="page"<?php endif; ?>>Sobre nós</a>
            </li>
            <li>
                <a href="<?= $safeNavPrefix ?>contactos.php"<?php if ($activePage === 'contactos'): ?> class="current" aria-current="page"<?php endif; ?>>Contactos</a>
            </li>
            <?php if ($isLoggedIn): ?>
                <li>
                    <a href="<?= $safeNavPrefix ?>dashboard.php"<?php if ($activePage === 'dashboard'): ?> class="current" aria-current="page"<?php endif; ?>>Dashboard</a>
                </li>
                <li><a href="<?= $safeNavPrefix ?>perfil.php">A minha conta</a></li>
                <?php if ($_SESSION['papel'] === 'admin'): ?>
                    <li><a href="<?= $safeNavPrefix ?>admin/index.php">Backoffice</a></li>
                <?php endif; ?>
                <li>
                    <form action="<?= $safeNavPrefix ?>logout.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(appCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit">Sair</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a href="<?= $safeNavPrefix ?>login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>