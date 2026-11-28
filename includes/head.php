<?php
$config = site_config();
$pageTitle = $pageTitle ?? ($config['nome'] . ' | Pato Branco e Sudoeste do Paraná');
$pageDescription = $pageDescription ?? ($config['slogan'] . '. ' . $config['advogado'] . ', ' . $config['oab'] . '.');
$canonicalPath = $canonicalPath ?? '';
$breadcrumbs = $breadcrumbs ?? null;
$faqData = $faqData ?? null;
$metaRobots = $metaRobots ?? null;
// Opcionais (adicionados em 2026-11-26, ver _backups/ALTERACOES.md). Se a
// página não definir, o comportamento é o mesmo de antes.
$ogDescription = $ogDescription ?? $pageDescription; // og:description diferente da meta description
$extraStyles = $extraStyles ?? [];                    // CSS extras da página, ex.: ['css/planejamento.css']
$jsonLd = $jsonLd ?? null;                            // JSON-LD próprio da página, substitui o LegalService padrão

$canonicalUrl = absolute_url($canonicalPath);

$jsonLdBlocks = [];

$jsonLdBlocks[] = $jsonLd ?? [
    '@context' => 'https://schema.org',
    '@type' => 'LegalService',
    'name' => $config['nome'],
    'description' => $config['slogan'] . '.',
    'telephone' => $config['telefone_e164'],
    'email' => $config['email'],
    'areaServed' => $config['area_atendida'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $config['endereco']['rua'] . ', ' . $config['endereco']['numero'],
        'addressLocality' => $config['endereco']['cidade'],
        'addressRegion' => $config['endereco']['uf'],
        'postalCode' => $config['endereco']['cep'],
        'addressCountry' => 'BR',
    ],
    'employee' => [
        '@type' => 'Person',
        'name' => $config['advogado'],
        'jobTitle' => 'Advogado',
        'identifier' => $config['oab'],
    ],
    'openingHoursSpecification' => [
        ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '09:00', 'closes' => '12:00'],
        ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '13:30', 'closes' => '18:00'],
    ],
];

if ($breadcrumbs) {
    $itemListElement = [];
    foreach ($breadcrumbs as $index => $crumb) {
        $item = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $crumb['nome']];
        $absolute = absolute_url($crumb['path']);
        if ($absolute) {
            $item['item'] = $absolute;
        }
        $itemListElement[] = $item;
    }
    $jsonLdBlocks[] = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $itemListElement,
    ];
}

if ($faqData) {
    $jsonLdBlocks[] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn ($item) => [
            '@type' => 'Question',
            'name' => $item[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]],
        ], $faqData),
    ];
}
?>
<head>
<?php if ($gtmId = gtm_id()): ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?= e($gtmId) ?>');</script>
<!-- End Google Tag Manager -->
<?php endif; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<?php if ($metaRobots): ?>
<meta name="robots" content="<?= e($metaRobots) ?>">
<?php endif; ?>
<?php if ($canonicalUrl): ?>
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php endif; ?>
<meta name="color-scheme" content="light">
<meta name="theme-color" content="#032E51">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e($config['nome']) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($ogDescription) ?>">
<?php if ($canonicalUrl): ?>
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDescription) ?>">
<?php /* Ícone da aba: monograma PB em círculo azul (adicionado em 2026-11-28). */ ?>
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="32x32" href="<?= asset('img/favicon/favicon-32.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= asset('img/favicon/icon-192.png') ?>">
<link rel="apple-touch-icon" href="<?= asset('img/favicon/apple-touch-icon.png') ?>">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?php foreach ($extraStyles as $style): ?>
<link rel="stylesheet" href="<?= asset($style) ?>">
<?php endforeach; ?>
<?php foreach ($jsonLdBlocks as $block): ?>
<script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>
</head>
