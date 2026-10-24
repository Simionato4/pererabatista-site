<?php
require_once __DIR__ . '/includes/helpers.php';
$config = site_config();
$pageTitle = 'Política de Privacidade | ' . $config['nome'];
$pageDescription = 'Como este site trata os dados de quem o visita, em conformidade com a LGPD.';
$canonicalPath = 'politica-de-privacidade';
$breadcrumbs = [
    ['nome' => 'Início', 'path' => ''],
    ['nome' => 'Política de Privacidade', 'path' => 'politica-de-privacidade'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include __DIR__ . '/includes/head.php'; ?>
<body>
<?php include __DIR__ . '/includes/gtm-body.php'; ?>
<main>
<?php include __DIR__ . '/includes/header.php'; ?>

  <section class="area-hero section-shell">
    <nav class="breadcrumb" aria-label="Você está aqui">
      <a href="<?= url('') ?>">Início</a> / <span>Política de Privacidade</span>
    </nav>
    <p class="eyebrow dark"><span></span> Privacidade</p>
    <h1>Política de<br><em>Privacidade.</em></h1>
    <p class="hero-text">Esta página explica, de forma simples, como os dados de quem visita este site são tratados, em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018).</p>
  </section>

  <section class="section section-shell" style="max-width:760px;">
    <h2 style="font-size:clamp(28px,4vw,38px);">1. Quem é o controlador dos dados</h2>
    <p class="hero-text" style="max-width:none;">
      <?= e($config['nome']) ?>, responsável <?= e($config['advogado']) ?>, <?= e($config['oab']) ?>,
      com sede em <?= e($config['endereco']['cidade']) ?> — <?= e($config['endereco']['uf']) ?>,
      é quem trata as informações relacionadas a este site.
    </p>

    <h2 style="font-size:clamp(28px,4vw,38px);">2. Este site não tem formulário</h2>
    <p class="hero-text" style="max-width:none;">
      Este site não coleta dados por meio de formulário de contato. Todo contato acontece por canais
      externos que você escolhe usar: WhatsApp, e-mail ou telefone. Ao clicar em um botão de WhatsApp,
      você é direcionado ao aplicativo ou site do WhatsApp (Meta), que tem sua própria política de privacidade.
    </p>

    <h2 style="font-size:clamp(28px,4vw,38px);">3. Cookies e ferramentas de terceiros</h2>
    <p class="hero-text" style="max-width:none;">
      Este site não utiliza cookies de rastreamento, pixels de redes sociais nem ferramentas próprias
      de análise de tráfego. Uma exceção é o vídeo institucional incorporado na página inicial, exibido
      por meio do player do YouTube (Google) — ao carregar ou reproduzir esse vídeo, o YouTube pode coletar
      dados de acordo com sua própria política de privacidade. Caso outras ferramentas sejam adicionadas
      no futuro — por exemplo, o Google Analytics —, esta política será atualizada antes da ativação e um
      aviso de cookies será exibido, quando exigido por lei.
    </p>

    <h2 style="font-size:clamp(28px,4vw,38px);">4. Dados tratados automaticamente pela hospedagem</h2>
    <p class="hero-text" style="max-width:none;">
      Como em qualquer site, o servidor que hospeda esta página pode registrar automaticamente dados técnicos
      de acesso, como endereço IP, data e hora da visita e tipo de navegador, para fins de segurança e
      funcionamento do serviço de hospedagem.
    </p>

    <h2 style="font-size:clamp(28px,4vw,38px);">5. Seus direitos como titular de dados</h2>
    <p class="hero-text" style="max-width:none;">
      Nos termos da LGPD, você pode solicitar a confirmação da existência de tratamento, o acesso,
      a correção, a eliminação ou a portabilidade de dados pessoais eventualmente tratados, bem como
      revogar consentimentos já dados. Para exercer esses direitos, entre em contato pelo e-mail abaixo.
    </p>

    <h2 style="font-size:clamp(28px,4vw,38px);">6. Alterações desta política</h2>
    <p class="hero-text" style="max-width:none;">
      Esta política pode ser atualizada para refletir mudanças no site ou na legislação. A data da
      última atualização está indicada ao final desta página.
    </p>

    <h2 style="font-size:clamp(28px,4vw,38px);">7. Contato</h2>
    <p class="hero-text" style="max-width:none;">
      Dúvidas sobre esta política ou sobre o tratamento de dados podem ser enviadas para
      <a href="mailto:<?= e($config['email']) ?>" style="color:var(--c-brand);text-decoration:underline;"><?= e($config['email']) ?></a>.
    </p>

    <p style="color:var(--c-muted);font-size:12px;margin-top:40px;">Última atualização: agosto de 2026.</p>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp-float.php'; ?>
</main>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
