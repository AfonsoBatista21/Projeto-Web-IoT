<header>
    <nav class="site-nav" aria-label="Navegação principal">
        <a class="site-brand" href="index.php" aria-label="EcoSports - página inicial">
            <img src="imagens/1.png" alt="EcoSports">
        </a>
        <ul class="site-nav-links">
            <li>
                <a href="index.php"<?php if ($activePage === 'index'): ?> class="current" aria-current="page"<?php endif; ?>>Início</a>
            </li>
            <li>
                <a href="sobrenos.php"<?php if ($activePage === 'sobrenos'): ?> class="current" aria-current="page"<?php endif; ?>>Sobre nós</a>
            </li>
            <li>
                <a href="contactos.php"<?php if ($activePage === 'contactos'): ?> class="current" aria-current="page"<?php endif; ?>>Contactos</a>
            </li>
        </ul>
    </nav>
</header>