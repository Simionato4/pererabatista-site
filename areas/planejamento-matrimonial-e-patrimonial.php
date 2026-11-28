<?php
// Landing page: Planejamento Matrimonial
// URL: /areas/planejamento-matrimonial-e-patrimonial  (regra 6 do .htaccess)
// Layout e textos: design "Planejamento Matrimonial — Perera Batista"
// (cópia em _referencias/layout-novo-Main.dc.html).
// Versão anterior (layout v0) guardada em _backups/2026-11-26-layout-v1/.

require_once __DIR__ . '/../includes/helpers.php';
$config = site_config();

// -- WhatsApp ---------------------------------------------------------------
const PM_SERVICO = 'planejamento_matrimonial_patrimonial';
const PM_MENSAGEM = 'Olá, Dr. João! Vim pela página de Planejamento Matrimonial e gostaria de orientação.';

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
$vantagens = [
    ['01', 'Escolha do regime de bens', 'Definir o regime a partir dos objetivos e do patrimônio de cada um, e não por padrão.'],
    ['02', 'Cláusulas da relação', 'Regras próprias do casal e consequências para o descumprimento, dentro dos limites da lei.'],
    ['03', 'Menos conflito', 'Um eventual divórcio ou dissolução já tem regras claras, sem discussão judicial longa e desgastante.'],
];

$momentos = [
    ['01 · NAMORANDO', 'Contrato de namoro', 'Registra que a relação é um namoro, sem intenção atual de constituir família.'],
    ['02 · VIVENDO JUNTOS', 'Escritura de união estável', 'Formaliza a união, a data de início e o regime de bens escolhido.'],
    ['03 · ANTES DE CASAR', 'Pacto antenupcial', 'Escritura pública feita antes da habilitação, com o regime e as cláusulas do casal.'],
    ['04 · JÁ CASADOS OU EM UNIÃO', 'Revisão do regime', 'Análise da situação atual e alteração do regime de bens, nos casados mediante pedido judicial.'],
];

$regimes = [
    ['01', 'Comunhão parcial', 'Regra quando não há pacto, também na união estável sem contrato. Comunicam-se os bens adquiridos onerosamente durante a união.'],
    ['02', 'Comunhão universal', 'Em regra, comunicam-se os bens de antes e de depois da união. Exige pacto.'],
    ['03', 'Separação convencional', 'Cada um mantém o próprio patrimônio, anterior e posterior à união. Exige pacto.'],
    ['04', 'Participação final nos aquestos', 'Cada um administra o seu durante a união. Na dissolução, cada um tem direito à metade dos bens adquiridos onerosamente pelo casal. Exige pacto.'],
    ['05', 'Separação obrigatória', 'Imposta por lei nas hipóteses do art. 1.641 do CC. Para maiores de setenta anos, pode ser afastada por escritura pública.'],
];

// Dados de contato: os oficiais do site (config/site.php). Ver nota no
// relatório sobre as diferenças do design (OAB 126.595 e endereço).
// Perguntas da triagem: lidas pelo divorcio.js (JSON no data-perguntas).
$perguntas = [
    ['q' => 'Em que momento está a relação?', 'o' => ['Estamos namorando', 'Moramos juntos ou vivemos em união estável', 'Vamos nos casar em breve', 'Já somos casados']],
    ['q' => 'O que vocês pretendem organizar?', 'o' => ['A escolha do regime de bens', 'Formalizar o namoro ou a união estável', 'Revisar ou alterar um regime ou documento existente', 'Ainda não sei, preciso de orientação']],
    ['q' => 'Já existe algum documento sobre a relação?', 'o' => ['Não, nenhum', 'Sim, pacto antenupcial', 'Sim, contrato de namoro ou escritura de união estável', 'Não sei informar']],
    ['q' => 'Há patrimônio ou empresa a considerar?', 'o' => ['Sim, imóveis, empresas ou outros bens', 'Sim, bens de menor complexidade', 'Não', 'Prefiro não avaliar agora']],
    ['q' => 'Qual é o momento da sua demanda?', 'o' => ['Casamento ou união marcados para os próximos meses', 'Pretendo resolver em breve', 'Estou buscando orientação para me planejar', 'Ainda não defini']],
];

$oab = $config['oab'];                                   // OAB/PR 128.595
$endereco = 'R. 5, 997, Centro, Mariópolis/PR';

// -- <head> (lido por includes/head.php) -------------------------------------
$pageTitle = 'Planejamento Matrimonial em Pato Branco e Mariópolis | PereraBatista';
$pageDescription = 'Contrato de namoro, união estável e pacto antenupcial. Regras definidas pelo casal, antes que a dúvida vire conflito. Dr. João Henrique Perera Batista, OAB/PR 128.595.';
$ogDescription = 'Contrato de namoro, união estável e pacto antenupcial. Regras definidas pelo casal, antes que a dúvida vire conflito.';
$canonicalPath = 'areas/planejamento-matrimonial-e-patrimonial';
$extraStyles = ['css/planejamento.css', 'css/divorcio.css']; // divorcio.css: estilos da triagem
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'LegalService',
    'name' => 'PereraBatista Advocacia — Planejamento Matrimonial',
    'telephone' => '+55 46 99127-5762',
    'email' => $config['email'],
    'url' => 'https://pererabatista.com/areas/planejamento-matrimonial-e-patrimonial',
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
<body class="pn-page pm-page">
<?php include __DIR__ . '/../includes/gtm-body.php'; ?>

<!-- HEADER e TOPO: restaurados da versão anterior (layout v0), a pedido.
     site-header--overlay: mesma classe do header da home. O main.js do site
     adiciona .is-scrolled ao rolar mais de 40px (transparente -> azul). -->
<header class="pm-header site-header--overlay">
  <a href="<?= url('') ?>" class="pm-brand" aria-label="PereraBatista Advocacia — voltar ao site"><?= logo_mark() ?></a>
  <nav class="pm-header-nav" aria-label="Navegação principal">
    <a class="pm-back-link" href="<?= url('') ?>">← Voltar ao site</a>
    <a class="nav-cta" <?= pm_wa_attrs('header') ?>><?= icon('whatsapp', 16) ?> Fale comigo</a>
  </nav>
</header>

<main>

<section class="pm-hero pm-hero--foto" id="inicio"><?php /* alvo do "Voltar ao início" do rodapé */ ?>
  <!-- Foto do escritório de fundo (a mesma da página de Divórcio).
       srcset: 1000px no celular, 2000px no computador. -->
  <img class="pm-hero-bg" src="<?= asset('img/escritorio/escritorio-2000.jpg') ?>"
       srcset="<?= asset('img/escritorio/escritorio-1000.jpg') ?> 1000w, <?= asset('img/escritorio/escritorio-2000.jpg') ?> 2000w"
       sizes="100vw" width="2000" height="1271" alt="" fetchpriority="high" decoding="async">
  <div class="section-shell pm-hero-content">
    <h1>Proteção patrimonial para o casal e para a <em>família.</em></h1>
    <p class="pm-hero-copy">Pacto antenupcial, contrato de namoro, união estável e organização do patrimônio da família. Eu explico as opções e elaboro o documento certo para o seu momento.</p>
    <a class="pm-button pm-button--wa" <?= pm_wa_attrs('hero') ?>><?= icon('whatsapp', 18) ?> Conversar no WhatsApp</a>
    <ul class="pm-badges">
      <li>OAB/PR 128.595</li>
      <li>Atendimento individual</li>
      <li>Comunicação clara</li>
      <li>Pato Branco e Sudoeste do Paraná</li>
    </ul>
  </div>
</section>

<!-- O QUE É -->
<section class="pn-section pn-cream">
  <div class="pn-wrap pn-split">
    <div class="pn-split-head">
      <p class="pn-eyebrow">O QUE É</p>
      <h2 class="pn-h2">Regras combinadas <em>antes</em></h2>
      <div class="pn-pills">
        <span class="pn-pill">PREVENTIVO</span>
        <span class="pn-pill">PROTETIVO</span>
      </div>
    </div>
    <div class="pn-split-body">
      <p>O planejamento matrimonial é a organização prévia, feita pelo casal, das regras e deveres patrimoniais e pessoais da relação, com caráter preventivo e protetivo.</p>
      <p>É indicado para quem vai casar ou iniciar uma união estável e também para quem já está casado ou vive em união e deseja organizar o patrimônio e as regras da vida a dois.</p>
    </div>
  </div>

  <!-- PARA QUE SERVE: agora dentro da mesma seção do "O que é" (juntadas
       para encurtar a página e abrir espaço para a triagem). -->
  <div class="pn-wrap pn-merged">
    <h3 class="pn-eyebrow pn-merged-title">PARA QUE SERVE · VANTAGENS DO PLANEJAMENTO</h3>
    <div class="pn-grid pn-grid--vantagens">
      <?php foreach ($vantagens as $i => [$num, $titulo, $texto]): ?>
      <article class="pn-card<?= $i === 2 ? ' pn-card--dark' : '' ?>">
        <span class="pn-num"><?= e($num) ?></span>
        <h3 class="pn-h3"><?= e($titulo) ?></h3>
        <p><?= e($texto) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- EM QUE MOMENTO -->
<section class="pn-section pn-white">
  <div class="pn-wrap">
    <p class="pn-eyebrow">QUANDO FAZER</p>
    <h2 class="pn-h2 pn-h2--gap-lg">Um instrumento para cada <em>momento</em></h2>
    <div class="pn-grid pn-grid--momentos">
      <?php foreach ($momentos as $i => [$etapa, $titulo, $texto]): ?>
      <article class="pn-moment<?= $i === 3 ? ' pn-moment--last' : '' ?>">
        <span class="pn-num"><?= e($etapa) ?></span>
        <h3 class="pn-h3 pn-h3--moment"><?= e($titulo) ?></h3>
        <p><?= e($texto) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- REGIMES -->
<section class="pn-section pn-cream">
  <div class="pn-wrap">
    <p class="pn-eyebrow">REGIMES DE BENS</p>
    <h2 class="pn-h2 pn-h2--gap">Qual regime de bens faz sentido para <em>vocês?</em></h2>
    <div class="pn-grid pn-grid--regimes">
      <?php foreach ($regimes as $i => [$num, $titulo, $texto]): ?>
      <article class="pn-regime<?= $i === 4 ? ' pn-regime--outline' : '' ?>">
        <span class="pn-num pn-num--sm"><?= e($num) ?></span>
        <h3 class="pn-h3 pn-h3--regime"><?= e($titulo) ?></h3>
        <p><?= e($texto) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="pn-note">Quadro informativo. A escolha depende da situação de cada casal.</p>
  </div>
</section>

<!-- TRIAGEM: mesmo componente da página de Divórcio (divorcio.css + divorcio.js) -->
<section id="triagem" class="pd-section pd-section--triagem pn-white">
  <div class="pn-wrap pd-triagem">
    <div class="pd-triagem-copy">
      <p class="pn-eyebrow pd-eyebrow--flat">PRIMEIRO CONTATO</p>
      <h2 class="pn-h2">Vamos compreender o seu <em>momento?</em></h2>
      <p class="pd-triagem-lede">Cinco perguntas rápidas ajudam a contextualizar sua demanda antes da conversa pelo WhatsApp.</p>
      <p class="pd-triagem-text">Não informe nomes, valores, números de documentos ou fatos íntimos nesta etapa. O preenchimento não constitui consulta jurídica nem contratação.</p>
      <p class="pd-triagem-small">As respostas ficam no seu navegador até você optar por abrir o WhatsApp.</p>
    </div>

    <div class="pd-quiz" data-quiz
         data-perguntas="<?= e(json_encode($perguntas, JSON_UNESCAPED_UNICODE)) ?>"
         data-intro="Olá! Gostaria de orientação sobre planejamento matrimonial."
         data-whatsapp="<?= e($config['whatsapp']) ?>">
      <div class="pd-progress" aria-hidden="true"><div class="pd-progress-bar" data-quiz-bar></div></div>

      <div class="pd-quiz-step" data-quiz-asking>
        <p class="pd-quiz-count" data-quiz-count aria-live="polite">Pergunta 1 de 5</p>
        <h3 class="pd-quiz-question" data-quiz-question tabindex="-1"><?= e($perguntas[0]['q']) ?></h3>
        <div class="pd-quiz-options" data-quiz-options role="group" aria-label="Opções de resposta"></div>
        <div class="pd-quiz-nav">
          <button type="button" class="pd-qbtn pd-qbtn--back" data-quiz-back disabled>Voltar</button>
          <button type="button" class="pd-qbtn pd-qbtn--next" data-quiz-next disabled>Continuar →</button>
        </div>
      </div>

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
<section id="contato" class="pn-contact">
  <div class="pn-wrap pn-about">
    <div class="pn-photo">
      <img src="<?= asset('img/advogado/joao-henrique.png') ?>" alt="Dr. João Henrique Perera Batista, advogado da PereraBatista Advocacia" width="1080" height="1350" loading="lazy" decoding="async">
    </div>
    <div class="pn-about-body">
      <p class="pn-eyebrow pn-eyebrow--light">ORIENTAÇÃO INDIVIDUAL</p>
      <h2 class="pn-h2 pn-h2--light">Um documento começa com uma boa <em>conversa.</em></h2>
      <p class="pn-about-text">O cartório formaliza o documento. O meu trabalho vem antes: entender a situação, explicar o efeito de cada opção e cuidar para que o documento proteja o patrimônio de cada um.</p>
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

<!-- Botão flutuante do site (verde, ícone branco), mantido da versão aprovada. -->
<a class="whatsapp-float" aria-label="Conversar no WhatsApp" <?= pm_wa_attrs('botao_flutuante') ?>>
  <?= icon('whatsapp', 28) ?>
  <span>WhatsApp</span>
</a>

<script src="<?= asset('js/main.js') ?>" defer></script>
<script src="<?= asset('js/planejamento.js') ?>" defer></script>
<script src="<?= asset('js/divorcio.js') ?>" defer></script>
</body>
</html>
