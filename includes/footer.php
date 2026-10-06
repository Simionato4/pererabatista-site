<?php $config = site_config(); ?>
<footer class="site-footer">
  <div class="section-shell footer-top">
    <div class="brand"><?= logo_mark() ?></div>
    <p>Atendimento em Mariópolis, Pato Branco e região do Sudoeste do Paraná.</p>
    <a class="footer-link" href="#inicio">Voltar ao início <?= icon('arrow-up-right', 16) ?></a>
  </div>
  <div class="section-shell footer-bottom">
    <span><?= e($config['nome']) ?> — <?= e($config['advogado']) ?> · <?= e($config['oab']) ?></span>
    <span>Conteúdo informativo. Não constitui consulta jurídica.</span>
    <a href="<?= url('politica-de-privacidade') ?>" style="text-decoration: underline;">Política de Privacidade</a>
  </div>
</footer>
