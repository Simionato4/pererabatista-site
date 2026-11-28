<?php
require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$areas = require __DIR__ . '/config/areas.php';
$areaSlugs = array_keys($areas);

$processo = [
    ['01', 'Primeiro contato', 'Você me conta o que aconteceu e o que precisa resolver.'],
    ['02', 'Análise da situação', 'Eu compreendo o contexto e verifico os documentos relevantes.'],
    ['03', 'Explicação dos caminhos', 'Apresento as alternativas possíveis de forma objetiva.'],
    ['04', 'Acompanhamento', 'Sigo ao seu lado na condução das próximas etapas.'],
];

$canonicalPath = '';

// Botão "Saiba mais" nos cards que têm página própria (sub-landing pages).
$saibaMais = [
    'divorcio' => 'areas/divorcio',
    'planejamento-matrimonial-patrimonial' => 'areas/planejamento-matrimonial-e-patrimonial',
];
$extraStyles = ['css/home-areas.css'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include __DIR__ . '/includes/head.php'; ?>
<body>
<?php include __DIR__ . '/includes/gtm-body.php'; ?>
<main>
<?php $headerOverlay = true; include __DIR__ . '/includes/header.php'; ?>

  <div id="inicio" class="hero-pin-wrap">
    <div class="hero-pin">
      <picture>
        <source media="(max-width: 800px)" srcset="<?= asset('img/hero/advogado-hero-mobile-1200.webp') ?>">
        <img
          class="hero-pin-bg"
          src="<?= asset('img/hero/advogado-hero-2000.webp') ?>"
          srcset="<?= asset('img/hero/advogado-hero-480.webp') ?> 480w, <?= asset('img/hero/advogado-hero-800.webp') ?> 800w, <?= asset('img/hero/advogado-hero-1200.webp') ?> 1200w, <?= asset('img/hero/advogado-hero-1600.webp') ?> 1600w, <?= asset('img/hero/advogado-hero-2000.webp') ?> 2000w"
          sizes="100vw"
          alt="<?= e($config['advogado']) ?>, advogado da <?= e($config['nome']) ?>"
          width="2000" height="1333"
          fetchpriority="high" decoding="async">
      </picture>
      <div class="hero-pin-overlay"></div>
      <div class="hero-pin-copy section-shell">
        <p class="eyebrow"><span></span> Advocacia no Sudoeste do Paraná</p>
        <h1>Segurança jurídica<br>para <em>proteger</em><br>o que importa.</h1>
        <p class="hero-text hero-location">Advocacia no Sudoeste do Paraná</p>
        <p class="hero-text">Advocacia estratégica para pessoas e empresas, com atuação próxima, técnica e individualizada na proteção de interesses, patrimônios, relações e negócios.</p>
        <a class="button button-whatsapp" href="<?= e(wa_link()) ?>" target="_blank" rel="noreferrer"><?= icon('whatsapp', 18) ?> Falar pelo WhatsApp</a>
      </div>
    </div>
  </div>

  <div class="site-scroll">

  <section class="trust-strip">
    <div class="section-shell trust-grid">
      <div class="reveal"><strong><?= e($config['oab']) ?></strong><span>Atuação profissional registrada</span></div>
      <div class="reveal"><strong>Atendimento individual</strong><span>Você fala diretamente comigo</span></div>
      <div class="reveal"><strong>Comunicação clara</strong><span>Explico cada etapa do caminho</span></div>
      <div class="reveal"><strong>Sudoeste do Paraná</strong><span>Presença regional e proximidade</span></div>
    </div>
  </section>

  <section id="atuacao" class="section section-shell">
    <div class="section-heading reveal">
      <h2>Áreas de <em>atuação.</em></h2>
    </div>
    <div class="areas-grid">
      <?php foreach ($areaSlugs as $index => $slug): $area = $areas[$slug]; ?>
        <article class="area-card reveal<?= $index === 3 || $index === 4 ? ' featured' : '' ?>">
          <span class="area-number"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
          <h3><?= e($area['titulo']) ?></h3>
          <p><?= e($area['subtitulo']) ?></p>
          <?php if (isset($saibaMais[$slug])): ?>
            <a class="area-saiba-mais" href="<?= e(url($saibaMais[$slug])) ?>">Saiba mais</a>
          <?php endif; ?>
          <a href="<?= e(wa_link($slug)) ?>" target="_blank" rel="noreferrer" aria-label="Falar sobre <?= e($area['titulo']) ?>"><?= icon('arrow-up-right', 18) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="advogado" class="section about-section">
    <div class="section-shell about-grid">
      <div class="about-visual reveal">
        <img src="<?= asset('img/advogado/joao-henrique.png') ?>" alt="<?= e($config['advogado']) ?>, advogado da <?= e($config['nome']) ?>" width="1080" height="1350" loading="lazy" decoding="async">
      </div>
      <div class="about-copy reveal">
        <h2>Conheça o profissional<br>por trás da <em>atuação jurídica.</em></h2>
        <div class="advogado-bio">
          <p class="advogado-nome">Dr. João Henrique Perera Batista</p>
          <p class="advogado-oab">Advogado — OAB/PR Nº. 128.595</p>
          <div class="advogado-bio-text">
            <p>Dr. João Henrique Perera Batista é advogado, regularmente inscrito na OAB, bacharel em Direito pelo Centro Universitário Mater Dei e pós-graduado em Direito Civil e Empresarial pela Pontifícia Universidade Católica do Paraná (PUCPR), além de possuir formação em Direito Imobiliário pela Faculdade Focus.</p>
            <p>É membro da Comissão de Direito das Famílias da OAB/PR e advogado da Associação Comercial e Empresarial de Mariópolis. Possui atuação concentrada nas áreas de Direito Civil, Família e Sucessões, Imobiliário e Empresarial.</p>
          </div>
        </div>
        <?php if (!empty($config['instagram'])): ?>
          <div class="signature">
            <a class="signature-social" href="<?= e($config['instagram']) ?>" target="_blank" rel="noreferrer"><?= icon('instagram', 15) ?> Instagram</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section id="processo" class="section section-shell process-section">
    <div class="section-heading reveal">
      <div>
        <p class="eyebrow dark"><span></span> Como funciona</p>
        <h2>Um caminho claro,<br><em>etapa por etapa.</em></h2>
      </div>
      <p>O atendimento é organizado para que você saiba o que está sendo analisado e quais são as possibilidades em cada momento.</p>
    </div>
    <div class="process-grid">
      <?php foreach ($processo as [$n, $t, $d]): ?>
        <div class="process-item reveal">
          <span><?= e($n) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="escritorio" class="section video-section">
    <div class="video-stage">
      <div class="video-frame">
        <video class="video-bg" poster="<?= asset('img/escritorio/poster.jpg') ?>" autoplay muted loop playsinline preload="auto">
          <source src="<?= asset('video/escritorio.mp4') ?>" type="video/mp4">
        </video>
      </div>
      <div class="video-features-wrap">
        <div class="video-features reveal">
          <div><?= icon('shield', 22) ?><div><strong>Privacidade</strong><span>Cada detalhe é tratado com sigilo.</span></div></div>
          <div><?= icon('user', 22) ?><div><strong>Acolhimento</strong><span>Um ambiente feito para ouvir.</span></div></div>
          <div><?= icon('scale', 22) ?><div><strong>Confiança</strong><span>Transparência em cada etapa.</span></div></div>
        </div>
      </div>
    </div>
  </section>

  <section id="contato" class="contact-section">
    <div class="section-shell contact-grid">
      <div class="reveal">
        <h2>O próximo passo<br>pode ser uma<br><em>conversa.</em></h2>
        <p class="contact-lede">Fale comigo para compartilhar a sua situação. Eu vou ouvir e explicar os caminhos possíveis.</p>
        <a class="button button-whatsapp" href="<?= e(wa_link()) ?>" target="_blank" rel="noreferrer"><?= icon('whatsapp', 18) ?> Fale pelo WhatsApp</a>
      </div>
      <div class="contact-details reveal">
        <a href="mailto:<?= e($config['email']) ?>"><?= icon('mail', 20) ?> <?= e($config['email']) ?></a>
        <a href="tel:<?= e($config['telefone_e164']) ?>"><?= icon('phone', 20) ?> <?= e($config['telefone_exibicao']) ?></a>
        <div class="contact-row">
          <div class="contact-address"><?= icon('map-pin', 20) ?><span><?= e($config['endereco']['rua']) ?>, <?= e($config['endereco']['numero']) ?> — <?= e($config['endereco']['bairro']) ?><br><?= e($config['endereco']['cidade']) ?> — <?= e($config['endereco']['uf']) ?>, <?= e($config['endereco']['cep']) ?></span></div>
          <?php if (!empty($config['instagram'])): ?>
            <a class="signature-social" href="<?= e($config['instagram']) ?>" target="_blank" rel="noreferrer"><?= icon('instagram', 15) ?> Instagram</a>
          <?php endif; ?>
        </div>
        <div class="hours"><strong>Horário de atendimento</strong><span><?= nl2br(e($config['horario'])) ?></span></div>
      </div>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
  </div><!-- /.site-scroll -->
<?php include __DIR__ . '/includes/whatsapp-float.php'; ?>
</main>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
