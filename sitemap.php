<?php
require_once __DIR__ . '/includes/helpers.php';

if (!absolute_url()) {
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Sitemap indisponivel: defina 'dominio' em config/site.php antes de publicar.\n";
    exit;
}

$paths = ['', 'politica-de-privacidade'];

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($paths as $path) {
    echo '  <url><loc>' . htmlspecialchars(absolute_url($path), ENT_XML1, 'UTF-8') . '</loc></url>' . "\n";
}
echo '</urlset>' . "\n";
