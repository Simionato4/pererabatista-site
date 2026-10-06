<?php
require_once __DIR__ . '/includes/helpers.php';

header('Content-Type: text/plain; charset=UTF-8');

echo "User-agent: *\n";
echo "Allow: /\n";

$sitemapUrl = absolute_url('sitemap.xml');
if ($sitemapUrl) {
    echo "Sitemap: {$sitemapUrl}\n";
}
