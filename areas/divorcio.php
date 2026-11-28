<?php
// Landing page: Divórcio
// URL: /areas/divorcio  (regra 6 do .htaccess)
// Layout e textos: design "Landing page Divórcio — Perera Batista"
// (cópia em _referencias/layout-divorcio-Main.dc.html).
// Header, contato e rodapé seguem o padrão já aprovado na página de
// Planejamento Matrimonial. Versão anterior em _backups/2026-11-27-divorcio-v1/.
// CSS: planejamento.css (base comum) + divorcio.css (topo, Entenda, triagem).
// JS: planejamento.js (rastreamento) + divorcio.js (triagem de 5 perguntas).

require_once __DIR__ . '/../includes/helpers.php';
$config = site_config();

// -- WhatsApp ---------------------------------------------------------------
const PM_SERVICO = 'divorcio';
const PM_MENSAGEM = 'Olá! Gostaria de orientação sobre divórcio.';

// Mesmo resultado do encodeURIComponent() do JavaScript.
function pm_wa_url(string $mensagem): string
{
    $codificada = strtr(rawurlencode($mensagem), ['%21' => '!', '%27' => "'", '%28' => '(', '%29' => ')', '%2A' => '*']);
    return 'https://wa.me/' . site_config()['whatsapp'] . '?text=' . $codificada;
}

// Atributos de todo link de WhatsApp. O data-wa-origem é lido por
// assets/js/planejamento.js, que faz o dataLayer.push no clique.
function pm_wa_attrs(string $origem, string $mensagem = PM_MENSAGEM): string
{
    return 'href="' . e(pm_wa_url($mensagem)) . '" target="_blank" rel="noopener noreferrer" data-wa-origem="' . e($origem) . '"';
}

// -- Conteúdo (literal do design) --------------------------------------------
$caminhos = [
    ['01', 'Divórcio consensual', 'Quando há acordo sobre bens, pensão e guarda. Pode ser feito em cartório ou homologado pelo juiz, conforme o caso.'],
    ['02', 'Divórcio litigioso', 'Quando não há consenso. O juiz decide os pontos em discussão, como bens, guarda e pensão.'],
    ['03', 'Partilha de bens', 'Divisão do patrimônio conforme o regime de bens, com análise de imóveis, empresas, investimentos e dívidas.'],
];

// Perguntas da triagem: lidas pelo divorcio.js (JSON no data-perguntas).
$perguntas = [
    ['q' => 'Em qual situação você se encontra?', 'o' => ['Estou considerando o divórcio', 'Já decidi me divorciar', 'O divórcio já foi iniciado', 'Preciso de orientação sobre um divórcio concluído']],
    ['q' => 'Há possibilidade de acordo?', 'o' => ['Sim, existe diálogo', 'Ainda não sei', 'Não há consenso', 'Prefiro conversar sobre isso no atendimento']],
    ['q' => 'Há filhos menores de idade envolvidos?', 'o' => ['Sim', 'Não', 'Prefiro informar durante o atendimento']],
    ['q' => 'Há patrimônio ou questões financeiras a organizar?', 'o' => ['Sim, imóveis, empresas ou outros bens', 'Sim, bens ou dívidas de menor complexidade', 'Não', 'Prefiro não avaliar agora']],
    ['q' => 'Qual é o momento da sua demanda?', 'o' => ['Preciso avaliar medidas com urgência', 'Pretendo iniciar o procedimento em breve', 'Estou buscando orientação para me planejar', 'Ainda não defini']],
];

$oab = $config['oab'];                                   // OAB/PR 128.595
$endereco = 'R. 5, 997, Centro, Mariópolis/PR';

// -- <head> (lido por includes/head.php) -------------------------------------
$pageTitle = 'Advogado de Divórcio em Pato Branco e Mariópolis | PereraBatista';
$pageDescription = 'Orientação jurídica individual para conduzir o divórcio com clareza, atenção aos filhos e cuidado com o patrimônio. Dr. João Henrique Perera Batista, OAB/PR 128.595.';
$ogDescription = 'Orientação jurídica individual para conduzir o divórcio com clareza, atenção aos filhos e cuidado com o patrimônio.';
$canonicalPath = 'areas/divorcio';
$extraStyles = ['css/planejamento.css', 'css/divorcio.css'];
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'LegalService',
    'name' => 'PereraBatista Advocacia — Divórcio',
    'telephone' => '+55 46 99127-5762',
    'email' => $config['email'],
    'url' => 'https://pererabatista.com/areas/divorcio',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'R. 5, 997, Centro',
        'addressLocality' => 'Mariópolis',
        'addressRegion' => 'PR',
        'postalCode' => '85525-000',
        'addressCountry' => 'BR',
    ],
    'areaServed' => ['Pato Branco', 'Mariópolis', 'Sudoeste do Paraná'],
    'employee' => ['@type' => 'Person', 'name' => 'Dr. João Henrique Perera Batista', 'honorificSuffix' => 'OAB/PR 128.595'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include __DIR__ . '/../includes/head.php'; ?>
<body class="pn-page pm-page" data-wa-servico="<?= e(PM_SERVICO) ?>">
<?php include __DIR__ . '/../includes/gtm-body.php'; ?>

<!-- Header igual ao da home: fixo e transparente; o main.js adiciona
     .is-scrolled ao rolar mais de 40px (transparente -> azul). -->
<header class="pm-header site-header--overlay">
  <a href="<?= url('') ?>" class="pm-brand" aria-label="PereraBatista Advocacia — voltar ao site"><?= logo_mark() ?></a>
  <nav class="pm-header-nav" aria-label="Navegação principal">
    <a class="pm-back-link" href="<?= url('') ?>">← Voltar ao site</a>
    <a class="nav-cta" <?= pm_wa_attrs('header') ?>><?= icon('whatsapp', 16) ?> Fale comigo</a>
  </nav>
</header>

<main>

<!-- TOPO -->
<section class="pd-hero" id="inicio"><?php /* alvo do "Voltar ao início" do rodapé */ ?>
  <!-- Foto do escritório de fundo, cobrindo o topo inteiro (atrás do header).
       srcset: o navegador baixa a versão de 1000px no celular e a de 2000px no computador. -->
  <img class="pd-hero-bg" src="<?= asset('img/escritorio/escritorio-2000.jpg') ?>"
       srcset="<?= asset('img/escritorio/escritorio-1000.jpg') ?> 1000w, <?= asset('img/escritorio/escritorio-2000.jpg') ?> 2000w"
       sizes="100vw" width="2000" height="1271" alt="" fetchpriority="high" decoding="async">
  <div class="pn-wrap pd-hero-inner">
    <div class="pd-hero-text">
      <h1 class="pd-h1">O divórcio exige <em>decisões bem orientadas.</em></h1>
      <p class="pd-lede">Orientação jurídica individual para conduzir o divórcio com clareza, atenção aos filhos e cuidado com o patrimônio.</p>
      <div class="pd-hero-actions">
        <a class="pd-btn pd-btn--sand" href="#triagem">Quero entender meu caso →</a>
        <a class="pd-btn pd-btn--outline" <?= pm_wa_attrs('hero') ?>>Conversar pelo WhatsApp</a>
      </div>
      <p class="pd-hero-note">Atendimento mediante contato prévio. Cada situação exige avaliação jurídica específica.</p>
      <ul class="pm-badges"><?php /* mesmos selos do planejamento (estilo em planejamento.css) */ ?>
        <li>OAB/PR 128.595</li>
        <li>Atendimento individual</li>
        <li>Comunicação clara</li>
        <li>Pato Branco e Sudoeste do Paraná</li>
      </ul>
    </div>
  </div>
</section>

<!-- ENTENDA -->
<section class="pd-section pn-cream">
  <div class="pn-wrap">
    <div class="pd-entenda-head">
      <div>
        <p class="pn-eyebrow pd-eyebrow">ENTENDA</p>
        <h2 class="pd-h2">Os caminhos do <em>divórcio</em></h2>
      </div>
      <p class="pd-entenda-intro">O caminho depende de haver acordo, filhos menores e patrimônio a dividir.</p>
    </div>
    <div class="pn-grid pd-grid">
      <?php foreach ($caminhos as $i => [$num, $titulo, $texto]): ?>
      <article class="pn-card pd-card<?= $i === 2 ? ' pn-card--dark' : '' ?>">
        <span class="pn-num"><?= e($num) ?></span>
        <h3 class="pn-h3 pd-h3"><?= e($titulo) ?></h3>
        <p><?= e($texto) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="pd-filhos">
      <div class="pd-filhos-label">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a2714c" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12.5"></line><circle cx="12" cy="16.2" r="0.6" fill="#a2714c"></circle></svg>
        <p class="pn-eyebrow pd-eyebrow">QUANDO HÁ FILHOS</p>
      </div>
      <p class="pd-filhos-text">Quando há filhos menores, o divórcio também define a <strong>guarda</strong>, a <strong>convivência</strong> e a <strong>pensão alimentícia</strong>, sempre considerando o melhor interesse da criança.</p>
    </div>
  </div>
</section>

<!-- TRIAGEM -->
<section id="triagem" class="pd-section pd-section--triagem pn-white">
  <div class="pn-wrap pd-triagem">
    <div class="pd-triagem-copy">
      <p class="pn-eyebrow pd-eyebrow--flat">PRIMEIRO CONTATO</p>
      <h2 class="pn-h2">Vamos compreender sua <em>situação?</em></h2>
      <p class="pd-triagem-lede">Cinco perguntas rápidas ajudam a contextualizar sua demanda antes da conversa pelo WhatsApp.</p>
      <p class="pd-triagem-text">Não informe nomes de terceiros, números de processos, documentos ou fatos íntimos nesta etapa. O preenchimento não constitui consulta jurídica nem contratação.</p>
      <p class="pd-triagem-small">As respostas ficam no seu navegador até você optar por abrir o WhatsApp.</p>
    </div>

    <div class="pd-quiz" data-quiz
         data-perguntas="<?= e(json_encode($perguntas, JSON_UNESCAPED_UNICODE)) ?>"
         data-whatsapp="<?= e($config['whatsapp']) ?>">
      <div class="pd-progress" aria-hidden="true"><div class="pd-progress-bar" data-quiz-bar></div></div>

      <!-- Perguntas (preenchido pelo divorcio.js) -->
      <div class="pd-quiz-step" data-quiz-asking>
        <p class="pd-quiz-count" data-quiz-count aria-live="polite">Pergunta 1 de 5</p>
        <h3 class="pd-quiz-question" data-quiz-question tabindex="-1"><?= e($perguntas[0]['q']) ?></h3>
        <div class="pd-quiz-options" data-quiz-options role="group" aria-label="Opções de resposta"></div>
        <div class="pd-quiz-nav">
          <button type="button" class="pd-qbtn pd-qbtn--back" data-quiz-back disabled>Voltar</button>
          <button type="button" class="pd-qbtn pd-qbtn--next" data-quiz-next disabled>Continuar →</button>
        </div>
      </div>

      <!-- Resumo -->
      <div class="pd-quiz-step" data-quiz-done hidden>
        <h3 class="pd-quiz-question pd-quiz-question--done" data-quiz-done-title tabindex="-1">Obrigado. Confira suas respostas.</h3>
        <div class="pd-summary" data-quiz-summary></div>
        <div class="pd-quiz-final">
          <a class="pd-btn pd-btn--wa" data-quiz-send href="#" target="_blank" rel="noopener noreferrer" data-wa-origem="triagem">Enviar pelo WhatsApp</a>
          <button type="button" class="pd-qbtn pd-qbtn--restart" data-quiz-restart>Refazer</button>
        </div>
      </div>

      <noscript>
        <p class="pd-triagem-text">Para responder às perguntas, ative o JavaScript. Você também pode <a <?= pm_wa_attrs('triagem_sem_js') ?>>falar direto pelo WhatsApp</a>.</p>
      </noscript>

      <p class="pd-quiz-legal">Ao prosseguir para o WhatsApp, o envio e o tratamento da mensagem estarão sujeitos às condições da plataforma e à <a href="<?= url('politica-de-privacidade') ?>">política de privacidade</a> do escritório.</p>
    </div>
  </div>
</section>
</main>

<!-- SOBRE E CONTATO -->
<section id="contato" class="pn-contact pd-contact">
  <div class="pn-wrap pn-about">
    <div class="pn-photo">
      <img src="<?= asset('img/advogado/joao-henrique.png') ?>" alt="Dr. João Henrique Perera Batista, advogado da PereraBatista Advocacia" width="1080" height="1350" loading="lazy" decoding="async">
    </div>
    <div class="pn-about-body">
      <p class="pn-eyebrow pn-eyebrow--light">ORIENTAÇÃO INDIVIDUAL</p>
      <h2 class="pn-h2 pn-h2--light">Um bom acordo começa com uma boa <em>conversa.</em></h2>
      <p class="pn-about-text">Cada família tem a sua história. O meu trabalho é ouvir, explicar os caminhos com clareza e cuidar para que a solução seja segura para os dois e, quando houver, para os filhos.</p>
      <div class="pn-details">
        <div>
          <p class="pn-name">Dr. João Henrique Perera Batista</p>
          <p class="pn-oab"><?= e($oab) ?></p>
        </div>
        <address class="pn-address">
          <a href="mailto:<?= e($config['email']) ?>"><?= icon('mail', 16) ?> <?= e($config['email']) ?></a>
          <a href="tel:<?= e($config['telefone_e164']) ?>"><?= icon('phone', 16) ?> <?= e($config['telefone_exibicao']) ?></a>
          <span><?= icon('map-pin', 16) ?> <?= e($endereco) ?></span>
        </address>
      </div>
      <a class="pn-btn pn-btn--wa pn-btn--start" <?= pm_wa_attrs('chamada_final') ?>>Falar pelo WhatsApp</a>
    </div>
  </div>
</section>

<?php // Rodapé: o mesmo arquivo da home (logo, atendimento, voltar ao início, política). ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>

<a class="whatsapp-float" aria-label="Conversar no WhatsApp" <?= pm_wa_attrs('botao_flutuante') ?>>
  <?= icon('whatsapp', 28) ?>
  <span>WhatsApp</span>
</a>

<script src="<?= asset('js/main.js') ?>" defer></script>
<script src="<?= asset('js/planejamento.js') ?>" defer></script>
<script src="<?= asset('js/divorcio.js') ?>" defer></script>
</body>
</html>
