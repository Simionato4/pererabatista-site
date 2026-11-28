<?php
// USO LOCAL APENAS — não enviar para a Hostinger.
//   php -S localhost:8000 _devrouter.php
//
// O servidor embutido do PHP não lê o .htaccess. Este arquivo imita, no
// ambiente local, as regras de URL que o .htaccess aplica no Apache:
//   - bloqueio de config/, includes/ e arquivos ocultos (.env);
//   - sitemap.xml e robots.txt gerados pelos .php;
//   - URL sem .php (/areas/x -> areas/x.php);
//   - 404 com a página 404.php.

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Impede "../" na URL de sair da pasta do site.
if (str_contains($uri, '..')) {
    http_response_code(400);
    echo 'Bad Request';
    return true;
}

// Regras 3 e 3b do .htaccess: config/, includes/ e arquivos ocultos (.env,
// .git...) nunca são servidos. Sem isso o php -S entregaria o .env como texto.
if (preg_match('#^/(config|includes|_backups|_referencias)/#', $uri) || preg_match('#(^|/)\.(?!well-known/)#', $uri)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

// Regra 4 do .htaccess.
if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}
if ($uri === '/robots.txt') {
    require __DIR__ . '/robots.php';
    return true;
}

// Arquivo estático existente (css, js, fontes, imagens): o php -S serve sozinho.
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file) && !str_ends_with($uri, '.php')) {
    return false;
}

// Página inicial.
if ($uri === '/') {
    require __DIR__ . '/index.php';
    return true;
}

// Regra 6 do .htaccess: URL sem extensão -> arquivo .php correspondente.
$clean = rtrim($uri, '/');
if (is_file(__DIR__ . $clean . '.php')) {
    chdir(dirname(__DIR__ . $clean . '.php'));
    require __DIR__ . $clean . '.php';
    return true;
}

// Acesso direto a um .php existente (ex.: /index.php).
if (str_ends_with($uri, '.php') && is_file($file)) {
    require $file;
    return true;
}

// ErrorDocument 404 do .htaccess.
http_response_code(404);
require __DIR__ . '/404.php';
return true;
