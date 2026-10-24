<?php
require_once __DIR__ . '/includes/helpers.php';
$config = site_config();
$pageTitle = 'Página não encontrada | ' . $config['nome'];
$pageDescription = 'A página que você procurava não foi encontrada.';
$metaRobots = 'noindex';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include __DIR__ . '/includes/head.php'; ?>
<body>
<?php include __DIR__ . '/includes/gtm-body.php'; ?>
<main>
<?php include __DIR__ . '/includes/header.php'; ?>

  <section class="section section-shell" style="text-align:center;padding:140px 0;">
    <p class="eyebrow dark" style="justify-content:center;"><span></span> Erro 404</p>
    <h1>Página não<br><em>encontrada.</em></h1>
    <p class="hero-text" style="margin-left:auto;margin-right:auto;">O endereço acessado não existe ou foi movido. Volte para a página inicial ou fale comigo pelo WhatsApp.</p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;margin-top:10px;">
      <a class="button button-light" href="<?= url('') ?>">Voltar ao início</a>
      <a class="button button-sand" href="<?= e(wa_link()) ?>" target="_blank" rel="noreferrer">Falar pelo WhatsApp <?= icon('arrow-up-right', 18) ?></a>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp-float.php'; ?>
</main>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
