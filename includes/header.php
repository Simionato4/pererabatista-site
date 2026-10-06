<?php $config = site_config(); ?>
<header class="site-header<?= !empty($headerOverlay) ? ' site-header--overlay' : '' ?>">
  <a href="#inicio" class="brand"><?= logo_mark() ?></a>
  <button type="button" class="menu-button" aria-label="Abrir menu">
    <?= icon('menu', 24, ['class' => 'icon-menu']) ?>
    <?= icon('x', 24, ['class' => 'icon-close']) ?>
  </button>
  <nav class="main-nav" aria-label="Navegação principal">
    <a href="#atuacao">Atuação</a>
    <a href="#advogado">O advogado</a>
    <a href="#processo">Como funciona</a>
    <a href="<?= e(wa_link()) ?>" target="_blank" rel="noreferrer" class="nav-cta"><?= icon('whatsapp', 16) ?> Fale comigo</a>
  </nav>
</header>
